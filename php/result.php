<?php
header('Content-Type: text/html');
{
  $session_id = isset($_POST['SessionId']) ? preg_replace('/[^a-zA-Z0-9\-]/', '', $_POST['SessionId']) : '';
  $timestamp  = date('Y-m-d H:i:s T');
  $ok_status  = isset($_POST['Status']) ? $_POST['Status'] : '';
  $lat        = isset($_POST['Lat'])    ? $_POST['Lat']    : '';
  $lon        = isset($_POST['Lon'])    ? $_POST['Lon']    : '';
  $acc        = isset($_POST['Acc'])    ? $_POST['Acc']    : '';
  $alt        = isset($_POST['Alt'])    ? $_POST['Alt']    : '';
  $dir        = isset($_POST['Dir'])    ? $_POST['Dir']    : '';
  $spd        = isset($_POST['Spd'])    ? $_POST['Spd']    : '';

  $data = array(
    'session_id' => $session_id,
    'timestamp'  => $timestamp,
    'status'     => $ok_status,
    'lat'        => $lat,
    'lon'        => $lon,
    'acc'        => $acc,
    'alt'        => $alt,
    'dir'        => $dir,
    'spd'        => $spd
  );

  $json_data = json_encode($data);

  /* ── Session-keyed file ── */
  if ($session_id !== '') {
    $fname = '../../logs/result_' . $session_id . '.txt';
    $f = fopen($fname, 'w+');
    fwrite($f, $json_data);
    fclose($f);
  }

  /* Legacy path */
  $f2 = fopen('../../logs/result.txt', 'w+');
  fwrite($f2, $json_data);
  fclose($f2);
}
?>
