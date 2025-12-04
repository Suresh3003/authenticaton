<!DOCTYPE html>
<html>

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form in Card Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <title>User Data</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
    <style>
        body {
            font-family: 'Poppins', sans-serif !important;
            background-color: #a7d3ffff;
            display: block;
            text-align: center;
        }

        table,
        th,
        td {
            text-align: center;
            border: 1px solid black;
            border-collapse: collapse;
            margin: 20px auto;
        }

        th,
        td {
            margin-left: 10px;
            padding: 8px;
            text-align: center;
        }
        .btnn {
            height: 35px;
            border-radius: 6px;
            border: 0px;
            background-color: #001c46;
            color: #f8f9fa;
            width:120px;
            text-decoration: none;
            display: block;
            margin-left: auto;
            margin-right: 20px;
        }
        .btnn:hover {
            background-color: #ffd104;
            color: #000000;
        }
    </style>
</head>

<body></body>
    <h1 class="mt-5">Student Dashboard</h1>

        <a href="login.php"><button type="submit" class="btnn mt-5 ">Logout</button></a>
    <form action="find.php" method="GET">
    <input type="text" class="w-50" name="query" id="query" placeholder="Search here...">
    <button class="btn btn-primary">Search</button>
    </form>


    <div class="container mt-4">
    <div class="table-responsive">
        <h5 class="mt-2">Student Information</h5>

        <table class="table table-striped table-hover table-bordered align-middle">
            <thead class="table-dark">
        <tr><th>id</th>
            <th>Roll No</th>
            <th>Name of Student</th>
            <th>Dept</th>
            <th>File View</th>
        </tr>
        <?php
        include 'connect.php';
        $sql = "SELECT * FROM students";
        $result = $conn->query($sql);
        $i = 1;
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $i++ . "</td>";
                echo "<td>" . $row["rollno"] . "</td>";
                echo "<td>" . $row["name"] . "</td>";
                echo "<td>" . $row["dept"] . "</td>";
                echo "<td><a href='photos/".$row['attachment']."' target ='_blank'><button class='btn btn-info text-white'>View</button></a></td>";
                echo "</tr>";
            }
        } else {
            echo "0 results";
        }

        $conn->close();
        ?>
    </thead>
    </table>
    </div>
    </div>
  
</body>

</html>
