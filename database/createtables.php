<?php

$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/eduTrack/database/database.php";
function clearTable($dbo, $tabName)
{
  $c = "delete from ".$tabName;
  $s = $dbo->conn->prepare($c);
  try {
    $s->execute();
    echo($tabName." cleared");
  } catch (PDOException $oo) {
    echo($oo->getMessage());
  }
}
$dbo = new Database();
$c = "create table student_details
(
    id int auto_increment primary key,
    roll_no varchar(20) unique,
    name varchar(50),
    email_id varchar(100)not null
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>student_details created");
} catch (PDOException $o) {
  echo ("<br>student_details not created");
}

$c = "create table course_details
(
    id int auto_increment primary key,
    code varchar(20) not null,
    title varchar(50)not null,
    credit int
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>course_details created");
} catch (PDOException $o) {
  echo ("<br>course_details not created");
}


$c = "create table faculty_details
(
    id int auto_increment primary key,
    user_name varchar(20) unique,
    name varchar(100),
    password varchar(50)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>faculty_details created");
} catch (PDOException $o) {
  echo ("<br>faculty_details not created");
}


$c = "create table session_details
(
    id int auto_increment primary key,
    year int,
    term varchar(50),
    unique (year,term)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>session_details created");
} catch (PDOException $o) {
  echo ("<br>session_details not created");
}



$c = "create table course_registration
(
    student_id int,
    course_id int,
    session_id int,
    primary key (student_id,course_id,session_id)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>course_registration created");
} catch (PDOException $o) {
  echo ("<br>course_registration not created");
}
clearTable($dbo, "course_registration");

$c = "create table course_allotment
(
    faculty_id int,
    course_id int,
    session_id int,
    primary key (faculty_id,course_id,session_id)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>course_allotment created");
} catch (PDOException $o) {
  echo ("<br>course_allotment not created");
}
clearTable($dbo, "course_allotment");

$c = "create table attendance_details
(
    faculty_id int,
    course_id int,
    session_id int,
    student_id int,
    on_date date,
    status varchar(10),
    primary key (faculty_id,course_id,session_id,student_id,on_date)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>attendance_details created");
} catch (PDOException $o) {
  echo ("<br>attendance_details not created");
}
clearTable($dbo, "attendance_details");

$c = "create table sent_email_details
(
    faculty_id int,
    course_id int,
    session_id int,
    student_id int,
    on_date date,
    id int auto_increment primary key,
    message varchar(200),
    to_email varchar(100)
)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
  echo ("<br>sent_email_details created");
} catch (PDOException $o) {
  echo ("<br>sent_email_details not created");
}
clearTable($dbo, "sent_email_details");

clearTable($dbo, "student_details");
$c = "insert into student_details
(id,roll_no,name,email_id)
values
    (1,'R001','Kavita Chandola','pratibhachandola358@gmail.com'),
    (2,'R002','Yogesh Joshi','pratibhachandola358@gmail.com'), 
    (3,'R003','Jyoti Pandey','pratibhachandola358@gmail.com'),
    (4,'R004','Isha Dhami','pratibhachandola358@gmail.com'), 
    (5,'R005','Ananya Sharma','pratibhachandola358@gmail.com'), 
    (6,'R006','Rohit Kumar','pratibhachandola358@gmail.com'),
    (7,'R007','Simran Kaur','pratibhachandola358@gmail.com'), 
    (8,'R008','Aditya Singh','pratibhachandola358@gmail.com'), 
    (9,'R009','Rahul Negi','pratibhachandola358@gmail.com'),
    (10,'R010','Neha Gupta','pratibhachandola358@gmail.com'), 
    (11,'R011','Vikram Joshi','pratibhachandola358@gmail.com'), 
    (12,'R012','Tanya Das','pratibhachandola358@gmail.com'),

    (13,'R013','Harshit Malhotra','pratibhachandola358@gmail.com'), 
    (14,'R014','Sneha Tiwari','pratibhachandola358@gmail.com'), 
    (15,'R015','Abhay Nair','pratibhachandola358@gmail.com'),
    (16,'R016','Vikas Chandola','pratibhachandola358@gmail.com'), 
    (17,'R017','Vishal Chandola','pratibhachandola358@gmail.com'), 
    (18,'R018','Nisha Agarwal','pratibhachandola358@gmail.com'),
    (19,'R019','Karan Patel','pratibhachandola358@gmail.com'), 
    (20,'R020','Ritika Sharma','pratibhachandola358@gmail.com'), 
    (21,'R021','Deepak Joshi','pratibhachandola358@gmail.com'),
    (22,'RO22','Ankita Pandey','pratibhachandola358@gmail.com'), 
    (23,'R023','Bharat Pandey','pratibhachandola358@gmail.com'),
    (24,'R024','Abhishek Pandey','pratibhachandola358@gmail.com')";

$s = $dbo->conn->prepare($c);
try {
  $s->execute();
} catch (PDOException $o) {
  echo ("<br>duplicate entry");
}

clearTable($dbo, "faculty_details");
$c = "insert into faculty_details
(id,user_name,password,name)
values
    (1,'arman','123','Arman Pandey'), 
    (2,'arvind','123','Arvind Reddy'), 
    (3,'pallavi','123','Pallavi'),
    (4,'anuj','123','Anuj Agarwal'), 
    (5,'anita','123','Anita Joshi'), 
    (6,'padma','123','Padma Joshi')";


$s = $dbo->conn->prepare($c);
try {
  $s->execute();
} catch (PDOException $o) {
  echo ("<br>duplicate entry");
}

clearTable($dbo, "session_details");
$c = "insert into session_details
(id,year,term)
values
(1,2025,'EVEN SEMESTER'),
(2,2025,'ODD SEMESTER'),
(3,2026,'EVEN SEMESTER')";

$s = $dbo->conn->prepare($c);
try {
  $s->execute();
} catch (PDOException $o) {
  echo ("<br>duplicate entry");
}

clearTable($dbo, "course_details");
$c = "insert into course_details
(id,title,code,credit)
values
   (1,'Database management system lab','CS101',4), 
   (2,'Data Structure','CS102',4),
   (3,'Software Engineering','CS201',4), 
   (4,'Operating System','CS302',4),
   (5,'THEORY OF COMPUTATION','CS301',3), 
   (6,'Introduction to Programming','CS202',3)";
$s = $dbo->conn->prepare($c);
try {
  $s->execute();
} catch (PDOException $o) {
  echo ("<br>duplicate entry");
}

//if any record already there in the table delete them
clearTable($dbo, "course_registration");
$c = "insert into course_registration
  (student_id,course_id,session_id)
  values
  (:sid,:cid,:sessid)";
$s = $dbo->conn->prepare($c);
//iterate over all the 24 students
//for each of them chose max 3 random courses, from 1 to 6

for ($i = 1; $i <= 24; $i++) {
  for ($j = 0; $j < 3; $j++) {
    $cid = rand(1, 6);
    //insert the selected course into course_registration table for 
    //session 1 and student_id $i
    try {
      $s->execute([":sid" => $i, ":cid" => $cid, ":sessid" => 1]);
    } catch (PDOException $pe) {
    }

    //repeat for session 2
    $cid = rand(1, 6);
    //insert the selected course into course_registration table for 
    //session 2 and student_id $i
    try {
      $s->execute([":sid" => $i, ":cid" => $cid, ":sessid" => 2]);
    } catch (PDOException $pe) {
    }

    //repeat for session 3
    $cid = rand(1, 6);
    //insert the selected course into course_registration table for 
    //session 2 and student_id $i
    try {
      $s->execute([":sid" => $i, ":cid" => $cid, ":sessid" => 3]);
    } catch (PDOException $pe) {
    }
  }
}


//if any record already there in the table delete them
clearTable($dbo, "course_allotment");
$c = "insert into course_allotment
  (faculty_id,course_id,session_id)
  values
  (:fid,:cid,:sessid)";
$s = $dbo->conn->prepare($c);
//iterate over all the 6 teachers
//for each of them chose max 2 random courses, from 1 to 6

for ($i = 1; $i <= 6; $i++) {
  for ($j = 0; $j < 2; $j++) {
    $cid = rand(1, 6);
    //insert the selected course into course_allotment table for 
    //session 1 and fac_id $i
    try {
      $s->execute([":fid" => $i, ":cid" => $cid, ":sessid" => 1]);
    } catch (PDOException $pe) {
    }

    //repeat for session 2
    $cid = rand(1, 6);
    //insert the selected course into course_allotment table for 
    //session 2 and student_id $i
    try {
      $s->execute([":fid" => $i, ":cid" => $cid, ":sessid" => 2]);
    } catch (PDOException $pe) {
    }

    //repeat for session 3
    $cid = rand(1, 6);
    //insert the selected course into course_allotment table for 
    //session 2 and student_id $i
    try {
      $s->execute([":fid" => $i, ":cid" => $cid, ":sessid" => 3]);
    } catch (PDOException $pe) {
    }
  }
}
