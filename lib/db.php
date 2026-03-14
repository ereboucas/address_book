<?php

  include_once("conn.php");

  function db_connect() {

    global $SERVER;
    global $PORT;
    global $USER;
    global $PASS;
    global $DATABASE;

    $conn_string = "host=$SERVER port=$PORT dbname=$DATABASE user=$USER";
    if ($PASS) {
      $conn_string .= " password=$PASS";
    }

    return pg_connect($conn_string);
  }

  function db_query($sql) {

    $rows = array();

    $link = db_connect();
    if ($link) {
      $result = pg_query($link, $sql);
      if ($result === false) {
        $rows[] = array(false);
      } elseif (pg_num_fields($result) == 0) {
        $rows[] = array(true);
      } else {
        while ($row = pg_fetch_assoc($result)) {
          $rows[] = $row;
        }
        pg_free_result($result);
      }
      pg_close($link);
    }

    return $rows;
  }

  function db_arr_escape($arr) {

    $arr_escaped = array();

    $link = db_connect();

    foreach ($arr as $field => $value) {
      $arr_escaped[$field] = pg_escape_string($link, $value);
    }

    pg_close($link);

    return $arr_escaped;

  }

?>
