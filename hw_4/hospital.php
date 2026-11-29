<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"]==="POST"){
    $id = $_POST ['id'];
    $name = $_POST['name'];
    $drname = $_POST['drname'];
    $dept = $_POST['dept'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $status = $_POST['status'];

    $sql = $conn -> prepare('Insert into HospitalDetails values (?,?,?,?,?,?,?)');
    $sql -> bind_param('isssdds',$id,$name,$drname,$dept,$date,$time,$status);
    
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
            <br><h1><center>Hospital Deatils Form</center></h1>
            <div class="container border rounded my-5 p-5 col-6 bg-black text-white"  style="font-weight: bold;">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Appointment ID</label>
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
                        <label for="" class="form-label">Patient Name</label>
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
                        <label for="" class="form-label">Doctor Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="drname"
                            id=""
                            aria-describedby="helpId"
                            placeholder="" Required
                        />
                    </div><br>
                    
                    Department
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="dept" value="Cardiology" />
                        <label class="form-check-label" for=""> Cardiology </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="dept" value="Neurology" />
                        <label class="form-check-label" for=""> Neurology </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="dept" value="Orthopadics" />
                        <label class="form-check-label" for=""> Orthopadics </label>
                    </div><br>
                    
                    <div class="mb-3">
                        <label class="form-label">Appointment Date</label>
                        <input type="date" class="form-control" name="date" Required>
                    </div><br>

                    <div class="mb-3">
                        <label class="form-label">Time</label>
                        <input type="time" class="form-control" name="time" required>
                    </div><br>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="Scheduled">Scheduled</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>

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
                        href="pdf.php"
                        role="button"
                        >Generate PDF</a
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
