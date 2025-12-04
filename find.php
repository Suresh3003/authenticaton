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
            width: 240px;
            text-decoration: none;
            display: block;
            margin: 50px auto;
        }

        .btnn:hover {
            background-color: #ffd104;
            color: #000000;
        }
    </style>
</head>

<body>
    <h1 class="mt-5">Student Information</h1>


    <form action="find.php" method="GET">
        <input type="text" class="w-50" name="query" id="query" placeholder="Search here...">
        <button class="btn btn-primary">Search</button>
    </form>


    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        <?php
        include 'connect.php';
        $finding = $_GET['query'];

        $sql = "SELECT * FROM Students WHERE name LIKE '%$finding%'";
        $result = $conn->query($sql);
        $i = 1;
        if ($result->num_rows > 0) {
            echo "<h3> Your Search Result : $finding</h3>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $i++ . "</td>";
                    echo "<td>" . $row["rollno"] . "</td>";
                    echo "<td>" . $row["name"] . "</td>";
                    echo "<td>" . $row["dept"] . "</td>";
                    echo "<td><a href='upload_file.php'?id=".$row['id']."'><button class='btn btn-info text-white'>View</button></a></td>";
                    echo "</tr>";
                }
        } else {
            echo "No results found.";
        }

        $conn->close();
        ?>
    </table>

    <a href="user.php"><button type="submit" class="btnn mt-5 ">&larr; Back</button></a>
</body>

</html>