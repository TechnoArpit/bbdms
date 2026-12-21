<?php

function bbdmsHandleAdminBloodRequestAction($dbh, $requestId, $action, $requestedStatus)
{
	if ($requestId <= 0) {
		return array('message' => 'Select a valid request.', 'type' => 'danger');
	}

	try {
		$requestQuery = $dbh->prepare('SELECT ID FROM tblbloodrequirer WHERE ID = :rid');
		$requestQuery->bindValue(':rid', $requestId, PDO::PARAM_INT);
		$requestQuery->execute();
		if (!$requestQuery->fetch(PDO::FETCH_ASSOC)) {
			return array('message' => 'The request could not be found.', 'type' => 'warning');
		}

		if ($action === 'delete') {
			$deleteQuery = $dbh->prepare('DELETE FROM tblbloodrequirer WHERE ID = :rid');
			$deleteQuery->bindValue(':rid', $requestId, PDO::PARAM_INT);
			$deleteQuery->execute();
			return array('message' => 'The request was deleted.', 'type' => 'success');
		}

		$allowedStatuses = array('Pending', 'Accepted', 'Declined', 'Completed');
		if ($action !== 'update_status' || !in_array($requestedStatus, $allowedStatuses, true)) {
			return array('message' => 'Select a valid status action.', 'type' => 'danger');
		}

		$updateQuery = $dbh->prepare('UPDATE tblbloodrequirer
			SET Status = :status, IsRead = :is_read, RespondedAt = NOW()
			WHERE ID = :rid');
		$updateQuery->execute(array(
			':status' => $requestedStatus,
			':is_read' => $requestedStatus === 'Pending' ? 0 : 1,
			':rid' => $requestId
		));

		return array('message' => 'Request status updated to ' . $requestedStatus . '.', 'type' => 'success');
	} catch (PDOException $exception) {
		error_log('Unable to update an admin-managed blood request.');
		return array('message' => 'Unable to update the request. Please try again.', 'type' => 'danger');
	}
}
