<?php 
require __DIR__ . '/connect.php';
try{
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $sql = "INSERT INTO exam_buses (bus_name, seats, city_id) VALUES (?, ?, ?)";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([$_POST['bus_name'],$_POST['seats'],$_POST['city_id']]);
        header('Location:index.php');
        exit;
    }

    $sql="SELECT * FROM exam_buses JOIN exam_cities ON exam_buses.city_id=exam_cities.city_id";
    $Buses=$pdo->query($sql)->fetchall();
    $Cities=$pdo->query('SELECT * FROM exam_cities');

}
catch(PDOException $e){
    ($e->getMessage());

}

 ?>

 <!DOCTYPE html>
 <html>
 <head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <title>Buses And Cities</title>
     <link rel="stylesheet" type="text/css" href="style.css">
 </head>
 <body>
    <h1>Buses</h1>


    <form method="post">
        Bus Name:<input type="text" name="bus_name">
        Seats: <input type="number" name="seats">
        City Name: <input type="number" name="city_id">
        <button type="Submit">Submit</button>
    </form>


    <table id="table">    
        <tr><th>Bus Name</th> <th>Seats</th> <th>City Name</th>
        </tr>     
        <?php foreach ($Buses as $b) { ?>     
        <tr>           
        <td><?=htmlspecialchars($b['bus_name'])?></td>     
        <td><?=htmlspecialchars($b['seats'])?></td>     
        <td><?=htmlspecialchars($b['city_name'])?></td>     
        </tr>      
        <?php } ?>
     </table>
 </body>
 </html>