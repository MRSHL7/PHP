<?php
include "db.php";

if(isset($_GET["id"])){
    $id = $_GET["id"];
    $sql =$conn->prepare("select * from projects where id = ?");
    $sql->bind_param("i",$id);
    $sql->execute();
    $user = $sql->get_result()->fetch_assoc();
}
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $status = $_POST['status'];
    $sdate = $_POST['sdate'];
    $edate = $_POST['edate'];

    $mysql = $conn->prepare("update projects set project_name=?, project_description=?, status=?, start_date=?, end_date=? where id=?");

    $mysql ->bind_param("sssssi",$name,$desc,$status,$sdate,$edate,$id);
    if($mysql->execute()){
        header("location:home.php");
    }
}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Update</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            
        </header>
        <main>
            <div class="container text-center fw-bold p-5 fst-italic">
                <h2>Update Page</h2>
            </div>
            <br>
            <div class="container col-5 rounded circle shadow p-5 fw-medium">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Project Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $user["project_name"]?>"
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Project Description</label>
                        <textarea class="form-control" name="desc" id="" rows="3" ><?= $user["project_description"]?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Status</label>
                        <select
                            class="form-select form-select-md"
                            name="status"
                            id=""
                            value="<?= $user["status"]?>"
                        >
                            <option selected>Select one</option>
                            <option value="Completed">Completed</option>
                            <option value="In-Progress">In-Progress</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                    

                    <div class="mb-3">
                        <label for="" class="form-label">Start Date</label>
                        <input type="date" name="sdate" id="" value="<?= $user["start_date"]?>">
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">End Date</label>
                        <input type="date" name="edate" id="" value="<?= $user["end_date"]?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        Submit
                    </button>
                    
                </form>    
            </div>
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>