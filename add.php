<?php
session_start();
$link = mysqli_connect("localhost", "root", "root123456", "group_01") // 建立MySQL的資料庫連結
or die("無法開啟MySQL資料庫連結!<br>");
$select_item="";
$user = $_SESSION['account'];
$fgo="";
$rad="";
$data="";
$chech="";
$url="add.php";
$nowaccount="";
$newemail="";
$newpassword="";
if(!empty($_POST['doc_to']) ){
    $select_item=$_POST["doc_to"];
    for($i=0;$i<count($select_item);$i++)
        $fgo=$fgo.$select_item[$i]." ";
}
if(!empty($_POST['doc_money']) ){
    $money="NT$".number_format($_POST["doc_money"]);
    
}
// 送出編碼的MySQL指令
mysqli_query($link, 'SET CHARACTER SET utf8');
mysqli_query($link, "SET collation_connection = 'utf8_unicode_ci'");
// 送出查詢的SQL指令
if(!empty($_FILES["doc_upload"]["name"]) ){
    
    
    $result = mysqli_query($link, "SELECT * FROM product");
    $num=mysqli_num_rows($result)+1;
    mysqli_free_result($result); 
    $name="product_".$num;
    $endname=$name.".jpg";
    $sql = "insert into product values ('" . $name . "','" . $_POST['doc_title'] . "','" . $money . "','" . $_POST['doc_titles'] . "','" . $fgo . "','" . $_POST['doc_type'] . "','" . $endname . "','" . $_POST['doc_number'] . "','" . $_POST['doc_money'] . "')";
}


if(!empty($_FILES["doc_upload"]["name"]) && $_FILES["doc_upload"]["type"]=="image/jpeg" &&  $_FILES["doc_upload1"]["type"]=="image/jpeg" &&  $_FILES["doc_upload2"]["type"]=="image/jpeg"  &&  $_FILES["doc_upload3"]["type"]=="image/jpeg"){
if ($_FILES['doc_upload']['error'] === UPLOAD_ERR_OK){

if (file_exists('assets/images/' . $_FILES['doc_upload']['name'])){
  } 
  else {
    $file = $_FILES['doc_upload']['tmp_name'];
    $dest = 'assets/images/' . "product_".$num.".jpg";
    move_uploaded_file($file, $dest);

    $file = $_FILES['doc_upload1']['tmp_name'];
    $dest = 'assets/images/' . "product_".$num."-1.jpg";
    move_uploaded_file($file, $dest);

    $file = $_FILES['doc_upload2']['tmp_name'];
    $dest = 'assets/images/' . "product_".$num."-2.jpg";
    move_uploaded_file($file, $dest);

    $file = $_FILES['doc_upload3']['tmp_name'];
    $dest = 'assets/images/' . "product_".$num."-3.jpg";
    move_uploaded_file($file, $dest);

    if ($result = mysqli_query($link, $sql)) // 送出查詢的SQL指令
      {
          $msg = "<span style='color:#0000FF'>資料新增成功!</span>";
          
      } else {
          $msg = "<span style='color:#FF0000'>資料新增失敗！<br>錯誤代碼：" . mysqli_errno($link) . "<br>錯誤訊息：" . mysqli_error($link) . "</span>";
      }
      header('Location:' .$url);
      exit();
  }
} 
else {
}
mysqli_close($link); // 關閉資料庫連結
}
  //以上為育維
  if(empty($row)) 
  if ($result = mysqli_query($link, "SELECT * FROM member order by account" )) {
      while ($row = mysqli_fetch_assoc($result)) {              
          $data .= "<tr><td align = 'center' valign='center' style='font-size:18px;'>" . $row["account"] . "</td><td align = 'center' valign='center' style='font-size:18px;'>" . $row["password"] . "</td><td align = 'center' valign='center' style='font-size:18px;'>" . $row["email"] . "</td><form action='' method='POST'>
          <td align = 'center' valign='center'><button type='submit' class='btn btn-danger btn-xs' onclick='remove(" .'"'. $row["account"] .'"'.")'>刪除</button></td></form>";
      }
      mysqli_free_result($result); // 釋放佔用的記憶體
  }

  if(isset($_POST['update']) && isset($_POST['account']))
  {
    $nowaccount = $_POST['account'];    
    if(!empty($_POST['password']))
    {
      $newpassword = $_POST['password'];
      mysqli_query($link, "UPDATE member SET password = '".$newpassword."' WHERE account = '". $nowaccount ."'");
    }    
    if(!empty($_POST['email']))
    {
      $newemail = $_POST['email'];
      mysqli_query($link, "UPDATE product SET inventory = ".$newemail." WHERE name = '". $nowaccount ."'");
    }
    header('Location: add.php');
    exit();
  }

  if(isset($_POST['new']) && $_POST['account']!= null && $_POST['password']!=null)
  {
    if($result = mysqli_query($link, "SELECT * FROM member where account = '".$_POST['new']."'"))
    {
        if($row = mysqli_fetch_assoc($result))
      {
        $check="$row[account]";
      }
      if($check != "")
        echo  '<script>alert("該帳號已存在")</script>';
      else
      {
        $sql = "insert into member (account,password,email) values ('" . $_POST['account'] . "','" . $_POST['password'] . "','" . $_POST['email'] . "')";
        if ($result = mysqli_query($link, $sql)) // 送出查詢的SQL指令
        {
          $msg = "<span style='color:#0000FF'>資料新增成功!</span>";
        } 
        else {
         $msg = "<span style='color:#FF0000'>資料新增失敗！<br>錯誤代碼：" . mysqli_errno($link) . "<br>錯誤訊息：" . mysqli_error($link) . "</span>";
        }
        header('Location: add.php');
        exit();
      }
    }
    mysqli_free_result($result); // 釋放佔用的記憶體
  }

  if(isset($_POST['btn_update'])) //更新產品
  {
    $nowaccount = $_POST['doc_title2'];
    if(!empty($_POST['doc_money2']))
    {
      $money="NT$".number_format($_POST["doc_money2"]);
      mysqli_query($link, "UPDATE product SET cost = ".$_POST["doc_money2"]." WHERE name = '". $nowaccount ."'");
      mysqli_query($link, "UPDATE product SET money = '".$money."' WHERE name = '". $nowaccount ."'");
    }
    
    if(!empty($_POST['doc_number2']))
    {
      $newemail = $_POST['doc_number2'];
      mysqli_query($link, "UPDATE product SET inventory = ".$newemail." WHERE name = '". $nowaccount ."'");
    }
    
    header('Location: add.php');
    exit();
  }

  if(isset($_POST['btn_delete'])) //更新產品
  {
    $sql = "delete from product where name = '" . $_POST['doc_title2'] . "'";
    mysqli_query($link, $sql);
    header('Location: add.php');
    exit();
  }

  mysqli_close($link); // 關閉資料庫連結
?>
<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
   
    <title>Book- About Page</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
<!--

TemplateMo 546 Sixteen Clothing

https://templatemo.com/tm-546-sixteen-clothing

-->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/templatemo-sixteen.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/add.css">
  </head>
<script>
$(document).ready(function($) {
  $("#form1").submit(function() {
      var message = "";

     
      <?php 
                $path=$_POST['doc_upload[]']; 
                echo 'alert(pathinfo($path, PATHINFO_EXTENSION));'
       ?>         
      var cnt_hobby = $("input:checkbox:checked[name='doc_to[]']").length;
      if (cnt_hobby <1) {
            $("#message").html("商品材質至少選擇一項 !");
            return false;
      }

      if(<?php echo "1==0"?>){
        return false;
      }
});
});
</script>
<script>
  function isHidden(oDiv,cDiv,qDiv){
      var vDiv = document.getElementById(oDiv);
      var xDiv = document.getElementById(cDiv);
      var yDiv = document.getElementById(qDiv);
      vDiv.style.display = 'block';
      xDiv.style.display = 'none';
      yDiv.style.display = 'none';
    }
      function remove(name)
      {
          var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("intro").innerHTML = this.responseText;
            }
          };
          xhttp.open("GET", "removeaccount.php?account="+name, true);
          xhttp.send();
      }
</script>
  <body>

    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>  
    <!-- ***** Preloader End ***** -->

    <!-- Header -->
    <header class="">
      <nav class="navbar navbar-expand-lg">
        <div class="container">
          <a class="navbar-brand" href="index.php"><h2>社長 <em>眼鏡</em></h2></a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">
              <li class="nav-item">
                <a class="nav-link" href="index.php">Home
                  <span class="sr-only">(current)</span>
                </a>
              </li> 
              <li class="nav-item">
                <a class="nav-link" href="products.php">產品</a>
              </li>
              <?php
              if (isset($_SESSION['account'])) {
                echo '<li class="nav-item"><a class="nav-link" href="cart.php">購物車</a></li>';
              } else {
                echo '<li class="nav-item"><a class="nav-link" href="contact.php">購物車</a></li>';
              }
              ?>
              <li class="nav-item"> 
                <a class="nav-link" href="about.php">網路商店介紹</a>
              </li>
              <?php
              if (isset($_SESSION['account'])) {
                echo '<li class="nav-item"><a class="nav-link" href="logout.php">登出</a></li>';
                if($_SESSION['level']==2)
                  echo '<li class="nav-item"><a class="nav-link" href="member.php">' . $_SESSION['account'] . '</a></li>';
                else
                  echo '<li class="nav-item"><a class="nav-link active" href="add.php">管理介面</a></li>';
              } else 
              {
                echo '<li class="nav-item"><a class="nav-link" href="contact.php">登入</a></li>';
              }
              ?>
            </ul>
          </div>
        </div>
      </nav>

    <div class="best-features about-features">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <br><br>
                <div class="section-heading">
              <button type="button" id="form-submit1" class="btn btn-danger" style="width:114px;height:47.6px;font-size:20px;" onclick="isHidden('div1','div2','div3')">新增商品</button>
              <button type="button" id="form-submit2" class="btn btn-danger" style="width:114px;height:47.6px;font-size:20px;" onclick="isHidden('div3','div1','div2')">更改商品</button>
              <button type="button" id="form-submit3" class="btn btn-danger" style="width:114px;height:47.6px;font-size:20px;" onclick="isHidden('div2','div3','div1')">用戶資料</button>
                </div>
                <div id="div1">
                <form class="form-horizontal form-inline" name="form1" id="form1" method="post"
                    enctype="multipart/form-data" action="add.php">
                    <input type="hidden" id="op_mode" name="op_mode" value="create">
                    <table class="table table-bordered" id="table1">
                        <tr>
                            <td class="col-md-2 td1 text-center">商品名稱</td>
                            <td class="col-md-4 text-center">
                                <div class='form-group'>
                                    <div class="row">
                                        <div class="col-md-12" id="doc_from">
                                            <input class="form-control" type="text" size="50" name="doc_title" id="doc_title" required="">
                                        </div>
                                    </div>
                                </div>
                            </td>                            
                        </tr>
                        <tr>
                            <td class="col-md-2 td1 text-center">商品材質</td>
                            <td class="col-md-10" colspan="3">
                                <span><input type="checkbox" name="doc_to[]" value="鈦金屬" class="checkbox-inline"> 鈦金屬
                                </span>
                                <span><input type="checkbox" name="doc_to[]" value="樹脂" class="checkbox-inline"> 樹脂
                                </span>
                                <span><input type="checkbox" name="doc_to[]" value="不鏽鋼" class="checkbox-inline"> 不鏽鋼
                                </span>
                                <span><input type="checkbox" name="doc_to[]" value="金屬" class="checkbox-inline"> 金屬
                                </span>
                            </td>
                        </tr>
                        <tr>
                            
                            <td class="col-md-2 td1 text-center">物品種類</td>
                            <td class="col-md-10 div_texbox" colspan="3">
                                <span><input type="radio" name="doc_type" value="方形" required  />
                                    方形</span>
                                <span><input type="radio" value="圓框款" name="doc_type" />
                                    圓框款</span>
                                <span><input type="radio" value="波士頓" name="doc_type" />
                                    波士頓</span>

                            </td>
                        </tr>
                        <tr>
                            <td class="col-md-2 td1 text-center">商品型號</td>
                            <td class="col-md-10" colspan="3">
                                <input class="form-control" type="text" size="50" name="doc_titles" id="doc_titles" required="">
                            </td>
                        </tr>
                        <tr>
                            <td class="col-md-2 td1 text-center">商品價錢</td>
                            <td class="col-md-10" colspan="3">
                                <input class="form-control" type="number" size="20" name="doc_money" id="doc_money" required="">
                            </td>
                        </tr>
                        <tr>
                            <td class="col-md-2 td1 text-center">商品數量</td>
                            <td class="col-md-10" colspan="3">
                                <input class="form-control" type="number" size="20" name="doc_number" id="doc_number" required="">
                            </td>
                        </tr>
                        <tr>
                            <td class="col-md-2 td1 text-center">商品圖片</td>
                            <td class="col-md-10" colspan="3">
                                <div class="col-md-12">
                                    <div class="form-group" id="div_upload">
                                        <div>
                                            <input type="file" name="doc_upload" id="doc_upload" accept=".jpg" required>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="col-md-2 td1 text-center">商品介紹圖片</td>
                            <td class="col-md-10" colspan="3">
                                <div class="col-md-6">
                                    <div class="form-group" id="div_upload">
                                        <div>
                                            <input type="file" name="doc_upload1" id="doc_upload1" accept=".jpg" required>
                                            <input type="file" name="doc_upload2" id="doc_upload2" accept=".jpg" required>
                                            <input type="file" name="doc_upload3" id="doc_upload3" accept=".jpg" required>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="col-md-12 text-center" colspan="4">
                                
                               
                                <button type="submit" class="btn btn-primary" name="btn_submit" id="btn_submit"><i
                                        class="fa fa-eye"></i> 確定送出
                                </button>
                                <button type="reset" class="btn btn-danger" name="btn_reset" id="btn_reset"><i
                                        class="fa fa-trash-restore"></i> 清除重填
                                </button>
                            </td>
                        </tr>
                    </table>
                </form>
                </div>
                <div id="div2" style='display:none'>
                  <form class="form-horizontal form-inline" name="form2" id="form2" method="post"
                    enctype="multipart/form-data" action="">
                      <table class="table table-bordered" id="table2">
                        <tr align="center">
                          <br>
                          <th class="div_title">帳戶名</th>
                          <th class="div_title">密碼</th>
                          <th class="div_title">email</th>
                          <th class="duv_title">刪除</th>
                          <?php echo $data ?>
                          <form action="" method="post" id="change">
                          <tr>
                          <td class="text-center">
                                <input type="text" id="account" name="account" placeholder="請輸入要更新的帳號"> 
                            </td>
                            <td class="text-center">
                                <input type="text" id="password" name="password">
                            </td>
                            <td class="text-center">
                                <input type="email" id="email" name="email">
                            </td>
                            <td align = 'center'>
                                <button type="submit" class="btn btn-primary btn-xs" name="update" id="update"></i>更新</button>
                                <button type="submit" class="btn btn-xs" name="new" id="new" style="background-color: orange;">新增</button>
                            </td>
                            </tr>
                            </form>
                        </tr>
                      </table>
                  </form>
                </div>
                <div id="div3" style="display: none;">
                  <form class="form-horizontal form-inline" name="form3" id="form3" method="post"
                    enctype="multipart/form-data" action="add.php">
                    <input type="hidden" id="op_mode" name="op_mode" value="create">
                    <table class="table table-bordered" id="table1">
                        <tr>
                            <td class="col-md-2 td1 text-center">商品名稱</td>
                            <td class="col-md-4 text-center">
                                <div class='form-group'>
                                    <div class="row">
                                        <div class="col-md-12" id="doc_from">
                                            <input class="form-control" type="text" size="50" name="doc_title2" id="doc_title2" required="">
                                        </div>
                                    </div>
                                </div>
                            </td>                            
                        </tr>
                        <tr>
                            <td class="col-md-2 td1 text-center">商品價錢</td>
                            <td class="col-md-10" colspan="3">
                                <input class="form-control" type="number" size="20" name="doc_money2" id="doc_money2">
                            </td>
                        </tr>
                        <tr>
                            <td class="col-md-2 td1 text-center">商品數量</td>
                            <td class="col-md-10" colspan="3">
                                <input class="form-control" type="number" size="20" name="doc_number2" id="doc_number2">
                            </td>
                        </tr>
                        <tr>
                            <td class="col-md-12 text-center" colspan="4">                               
                                <button type="submit" class="btn btn-primary" name="btn_update" id="btn_update"><i
                                        class="fa fa-eye"></i> 確定更新
                                </button>
                                <button type="submit" class="btn btn-danger" name="btn_delete" id="btn_delete"><i
                                        class="fa fa-trash-restore"></i> 刪除產品
                                </button>
                            </td>
                        </tr>
                    </table>
                </form>
                </div>
             <div id="message" nmae="message" class="form-group message" align='center' ></div>

            </div>
          </div>
        </div>
      </div>
    </div>
    

    <?php include("footer.php"); ?>


    <script language = "text/Javascript"> 
      cleared[0] = cleared[1] = cleared[2] = 0; //set a cleared flag for each field
      function clearField(t){                   //declaring the array outside of the
      if(! cleared[t.id]){                      // function makes it static and global
          cleared[t.id] = 1;  // you could use true and false, but that's more typing
          t.value='';         // with more chance of typos
          t.style.color='#fff';
          }
      }
    </script>


  </body>

</html>
