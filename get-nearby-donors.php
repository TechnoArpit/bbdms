<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

function respondWithJson($statusCode, $payload)
{
	http_response_code($statusCode);
	echo json_encode($payload);
	exit;
}

function parseBoundedNumber($value, $minimum, $maximum)
{
	if (!is_string($value) || !is_numeric($value)) {
		return null;
	}

	$value = (float) $value;
	if (!is_finite($value) || $value < $minimum || $value > $maximum) {
		return null;
	}

	return $value;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
	header('Allow: GET');
	respondWithJson(405, array('success' => false, 'error' => 'Method not allowed'));
}

$latitude = isset($_GET['lat']) && is_string($_GET['lat'])
	? parseBoundedNumber($_GET['lat'], -90, 90)
	: null;
$longitude = isset($_GET['lng']) && is_string($_GET['lng'])
	? parseBoundedNumber($_GET['lng'], -180, 180)
	: null;
$radius = isset($_GET['radiusKm'])
	? parseBoundedNumber($_GET['radiusKm'], 0.000001, PHP_FLOAT_MAX)
	: 10.0;
$bloodGroup = !isset($_GET['bloodgroup'])
	? ''
	: (is_string($_GET['bloodgroup']) ? trim($_GET['bloodgroup']) : null);

if ($latitude === null || $longitude === null || $radius === null || $bloodGroup === null) {
	respondWithJson(422, array('success' => false, 'error' => 'Valid lat, lng, and radiusKm are required'));
}

require 'includes/config.php';

try {
	$sql = 'SELECT
			d.id,
			d.FullName,
			d.BloodGroup,
			d.Age,
			d.Gender,
			d.latitude,
			d.longitude,
			6371 * 2 * ASIN(SQRT(LEAST(1, GREATEST(0,
				POWER(SIN(RADIANS(d.latitude - origin.search_latitude) / 2), 2)
				+ COS(RADIANS(origin.search_latitude)) * COS(RADIANS(d.latitude))
				* POWER(SIN(RADIANS(d.longitude - origin.search_longitude) / 2), 2)
			)))) AS distance_km
		FROM tblblooddonars AS d
		CROSS JOIN (SELECT :latitude AS search_latitude, :longitude AS search_longitude) AS origin
		WHERE d.is_location_enabled = 1
			' . ($bloodGroup !== '' ? 'AND d.BloodGroup = :bloodgroup' : '') . '
			AND d.latitude IS NOT NULL
			AND d.longitude IS NOT NULL
		HAVING distance_km <= :radius
		ORDER BY distance_km ASC';
	$query = $dbh->prepare($sql);
	$parameters = array(
		':latitude' => $latitude,
		':longitude' => $longitude,
		':radius' => $radius
	);
	if ($bloodGroup !== '') {
		$parameters[':bloodgroup'] = $bloodGroup;
	}
	$query->execute($parameters);

	$donors = array();
	while ($donor = $query->fetch(PDO::FETCH_ASSOC)) {
		$donors[] = array(
			'id' => (int) $donor['id'],
			'FullName' => $donor['FullName'],
			'BloodGroup' => $donor['BloodGroup'],
			'Age' => $donor['Age'],
			'Gender' => $donor['Gender'],
			'distance_km' => (float) $donor['distance_km'],
			'latitude' => (float) $donor['latitude'],
			'longitude' => (float) $donor['longitude']
		);
	}

	respondWithJson(200, array('success' => true, 'donors' => $donors));
} catch (PDOException $exception) {
	respondWithJson(500, array('success' => false, 'error' => 'Unable to retrieve nearby donors'));
}
