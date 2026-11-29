<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"]==="POST"){
    $id = $_POST ['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $dept = $_POST['dept'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];
    $date = $_POST['date'];

    $sql = $conn -> prepare('Insert into Employee values (?,?,?,?,?,?,?)');
    $sql -> bind_param('issssds',$id,$name,$email,$dept,$designation,$salary,$date);
    
    if($sql -> execute()){
        echo "<script> alert('Data Inserted Successfully.') </script>";
    } else {
        echo "<script> alert('Failed to Insert Data. Please Try Again.') </script>";
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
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
            <!-- place navbar here -->
        </header>
        <main>
            <br><h1><center>Employee Deatils Form</center></h1>
            <div class="container border rounded my-5 p-5 col-6 bg-black text-white"  style="font-weight: bold;">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Employee ID</label>
                        <input
                            type="number"
                            class="form-control"
                            name="id"
                            id=""
                            aria-describedby="helpId"
                            placeholder="" Required
                        />
                    </div><br>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Employee Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder="" Required
                        />
                    </div><br>
    
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="emailHelpId"
                            placeholder="" Required
                        />
                    </div><br>
                    
                    Department
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="dept" value="IT" />
                        <label class="form-check-label" for=""> IT </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="dept" value="Sales" />
                        <label class="form-check-label" for=""> Sales </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="dept" value="Accounting" />
                        <label class="form-check-label" for=""> Accounting </label>
                    </div><br>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Designation</label>
                        <input
                            type="text"
                            class="form-control"
                            name="designation"
                            id=""
                            aria-describedby="helpId"
                            placeholder="" Required
                        />
                    </div><br>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Salary</label>
                        <input
                            type="number"
                            class="form-control"
                            name="salary"
                            id=""
                            aria-describedby="helpId"
                            placeholder="" Required
                        />
                    </div><br>
                    
                    <div class="mb-3">
                        <label class="form-label">Joining Date</label>
                        <input type="date" class="form-control" name="date" Required>
                    </div><br>

                    <button
                        type="Submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                    <a
                        name=""
                        id=""
                        class="btn btn-primary"
                        href="csv.php"
                        role="button"
                        >Export to Excel</a
                    >
                    
                    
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
