<?php
require('database.php');
$config =  require('config.php');
$db = new Database($config['database']);

$posts=$db->query("select * from posts")->fetchAll();
echo '<pre>';
print_r($posts);
echo '</pre>';

//   //connect to the database
//   $dsn=("mysql:host=localhost;port=3306;dbname=mydata;user=root;charset=utf8mb4");
//   $pdo=new PDO($dsn);
//   $statement=$pdo->prepare("select * from posts");
//   $statement->execute();
//   $posts=$statement->fetchAll(PDO::FETCH_ASSOC);
//   foreach($posts as $post)
//   {
//     echo "<li>".$post['email']."<li>";
//   }
?>