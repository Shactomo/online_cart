<?php
  session_start();
  $link = mysqli_connect("localhost", "root", "root123456", "group_01") // 建立MySQL的資料庫連結
  or die("無法開啟MySQL資料庫連結!<br>");
  // 送出編碼的MySQL指令
  mysqli_query($link, 'SET CHARACTER SET utf8');
  mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");    
  $user = $_SESSION['account'];
  $data = "";
  if(isset($_GET['account']))
  { 
      $delaccount = $_GET['account'];
      $result = mysqli_query($link, "SELECT * FROM cart where account = '$user'");
      $sql = "delete from cart where account = '$delaccount'";
      mysqli_query($link, $sql);
      $sql = "delete from evaluate where name = '$delaccount'";
      mysqli_query($link, $sql);
      $sql = "delete from member where account = '$delaccount'";
      mysqli_query($link, $sql);
      if ($result = mysqli_query($link, "SELECT * FROM member order by account" )) {
      while ($row = mysqli_fetch_assoc($result)) {              
          $data .= "<tr><td align = 'center' valign='center' style='font-size:18px;'>" . $row["account"] . "</td><td align = 'center' valign='center' style='font-size:18px;'>" . $row["password"] . "</td><td align = 'center' valign='center' style='font-size:18px;'>" . $row["email"] . "</td><form action='' method='POST'>
          <td align = 'center' valign='center'><button type='submit' name='update' id='update' class='btn' style='background-color: lightblue;' onclick='change(" .'"'. $row["account"] .'"'.")'>更改</button> <button type='submit' class='btn btn-danger btn-xs' onclick='remove(" .'"'. $row["account"] .'"'.")'>刪除</button></td></form>";
      }
      echo $data; 
      mysqli_free_result($result); // 釋放佔用的記憶體
      }
  }
  mysqli_close($link); // 關閉資料庫連結
?>