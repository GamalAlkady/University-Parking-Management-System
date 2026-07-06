<?php
$item = new Booking();

// if request from java script
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    if (isset($_POST["vehicle"])) {
        $vehicle_data = (array)json_decode($_POST['vehicle']);
        $booking_data = (array)json_decode($_POST['booking']);

        $vehicle = new Vehicle();
        $vehicle_id = $vehicle->Insert($vehicle_data);

        if (is_numeric($vehicle_id)) {
            $booking_data['vehicle_id'] = $vehicle_id;
            $booking_data['status_booking'] = "new";
            $book_id = $item->Insert($booking_data);
            if (is_numeric($book_id)) echo json_encode(["response" => "On-demand"]);
            else echo json_encode(["response" => "failed booking"]);
        } else json_encode(["response" => "failed add vehicle"]);
    }

    // when use request booking
    elseif (isset($_POST['booking'])) {
        $booking_data = (array)json_decode($_POST['booking']);
        $book_id = $item->Insert($booking_data);
        if (is_numeric($book_id)) echo json_encode(["response" => "On-demand"]);
        else echo json_encode(["response" => "failed booking"]);
    }

    // when change notify
    elseif (isset($_POST['ids'])){
        $idsBooking=$_POST['ids'];
        foreach ($idsBooking as $idBooking){
            $item_id = $item->Update(['is_notify'=>1,'id'=>$idBooking]);
            echo json_encode($item_id);
        }
        $item->close();
        die();
    }
    else {
        $res = $item->Update($_POST);
        echo json_encode($res);
    }
    die();
}




if (isset($_POST['accept_booking'])) {
    $id = $_POST['accept_booking'];
    $duration = $_POST['duration'];
    $slot_id = $_POST['slot_id'];
    $res = $item->Update(['id' => $id, 'status_booking' => 'reserved']);

    if ($res == 1) {
        if ($slot_id != '') {
//            var_dump($slot_id);
            $slot = new Slot();
            $res = $slot->ChangeStatus(1, $slot_id);
        }
    }

//    die();
    if (isset($_POST['return_url'])) redirect($_POST['return_url']);
    else redirect('requests');
} elseif (isset($_POST['reject_booking'])) {
    $id = $_POST['reject_booking'];
    $item->Update(['id' => $id, 'status_booking' => 'reject']);
    if (isset($_POST['return_url'])) redirect($_POST['return_url']);
    else redirect('requests');
} elseif (isset($_POST['completed_booking'])) {
    $id = $_POST['completed_booking'];
    $slot_id = $_POST['slot_id'];
    $res = $item->Update(['id' => $id, 'status_booking' => 'completed']);
    if ($res == 1) {
        if ($slot_id != '') {
            $slot = new Slot();
            $res = $slot->ChangeStatus(0, $slot_id);
        }
    }
    if (isset($_POST['return_url'])) redirect($_POST['return_url']);
    else redirect('requests');
} elseif (isset($_POST['delete_booking'])) {
    $item->Delete($_POST['delete_booking']);
    redirect('parkis');
}
die();
?>


