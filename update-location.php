<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

function respondWithJson($statusCode, $payload)
{
	http_response_code($statusCode);
	echo json_encode($payload);
	exit;
}

function isValidCoordinate($value, $minimum, $maximum)
{
	if (!is_numeric($value)) {
		return false;
	}

	$value = (float) $value;
	return is_finite($value) && $value >= $minimum && $value <= $maximum;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Allow: POST');
	respondWithJson(405, array('success' => false, 'error' => 'Method not allowed'));
}

if (!isset($_SESSION['bbdmsdid']) || !is_numeric($_SESSION['bbdmsdid'])) {
	respondWithJson(401, array('success' => false, 'error' => 'Donor login required'));
}

$payload = json_decode(file_get_contents('php://input'), true);
if (json_last_error() !== JSON_ERROR_NONE || !is_array($payload)) {
	respondWithJson(400, array('success' => false, 'error' => 'Invalid JSON body'));
}

if (!array_key_exists('is_location_enabled', $payload)
	|| !(is_bool($payload['is_location_enabled'])
		|| (is_int($payload['is_location_enabled']) && ($payload['is_location_enabled'] === 0 || $payload['is_location_enabled'] === 1)))) {
	respondWithJson(422, array('success' => false, 'error' => 'is_location_enabled must be a boolean'));
}

$isLocationEnabled = (bool) $payload['is_location_enabled'];
$latitude = array_key_exists('latitude', $payload) ? $payload['latitude'] : null;
$longitude = array_key_exists('longitude', $payload) ? $payload['longitude'] : null;

if ($isLocationEnabled) {
	if (!isValidCoordinate($latitude, -90, 90) || !isValidCoordinate($longitude, -180, 180)) {
		respondWithJson(422, array('success' => false, 'error' => 'Valid latitude and longitude are required when enabling location'));
	}
} elseif (($latitude !== null && !isValidCoordinate($latitude, -90, 90))
	|| ($longitude !== null && !isValidCoordinate($longitude, -180, 180))) {
	respondWithJson(422, array('success' => false, 'error' => 'Latitude or longitude is out of range'));
}

$latitude = $isLocationEnabled ? (float) $latitude : null;
$longitude = $isLocationEnabled ? (float) $longitude : null;

require 'includes/config.php';

try {
	$sql = 'UPDATE tblblooddonars
		SET latitude = :latitude,
			longitude = :longitude,
			is_location_enabled = :is_location_enabled,
			location_updated_at = NOW()
		WHERE id = :id';
	$query = $dbh->prepare($sql);
	$query->execute(array(
		':latitude' => $latitude,
		':longitude' => $longitude,
		':is_location_enabled' => $isLocationEnabled ? 1 : 0,
		':id' => (int) $_SESSION['bbdmsdid']
	));

	if ($query->rowCount() === 0) {
		$check = $dbh->prepare('SELECT id FROM tblblooddonars WHERE id = :id');
		$check->execute(array(':id' => (int) $_SESSION['bbdmsdid']));
		if (!$check->fetch(PDO::FETCH_ASSOC)) {
			respondWithJson(404, array('success' => false, 'error' => 'Donor account not found'));
		}
	}

	respondWithJson(200, array('success' => true));
} catch (PDOException $exception) {
	respondWithJson(500, array('success' => false, 'error' => 'Unable to update donor location'));
}
