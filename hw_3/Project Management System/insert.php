<?php

include "db.php";

if($_SERVER['REQUEST_METHOD']==="POST"){
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $status = $_POST['status'];
    $sdate = $_POST['sdate'];
    $edate = $_POST['edate'];

    $sql = $conn -> prepare("Insert into projects (project_name,project_description,status,start_date,end_date) values (?,?,?,?,?)");
    $sql -> bind_param("sssss",$name,$desc,$status,$sdate,$edate);
    
    if($sql -> execute()){
        header("location:home.php");
    }

}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Insert</title>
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
            <nav
                class="navbar navbar-expand-lg navbar-light bg-light"
            >
                <div class="container">
                    <a class="navbar-brand" href="#"></a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                               <a class="nav-link" href="home.php">Home</a>
                            </li>
                            <li class="nav-item">
                                
                                <a class="nav-link" href="insert.php" aria-current="page"
                                    >Insert
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="update.php">Update</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="delete.php">Delete</a>
                            </li>
                        </ul>
                        <form class="d-flex my-2 my-lg-0">
                            <a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="sigin.php"
                                role="button"
                                >Logout</a
                            >
                        </form>
                    </div>
                </div>
            </nav>
        </header>
        <main>
            <div class="container text-center fw-bold p-5 fst-italic">
                <h2>Insert Page</h2>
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
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Project Description</label>
                        <textarea class="form-control" name="desc" id="" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Status</label>
                        <select
                            class="form-select form-select-md"
                            name="status"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Completed">Completed</option>
                            <option value="In-Progress">In-Progress</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                    

                    <div class="mb-3">
                        <label for="" class="form-label">Start Date</label>
                        <input type="date" name="sdate" id="">
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">End Date</label>
                        <input type="date" name="edate" id="">
                    </div>
                    
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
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