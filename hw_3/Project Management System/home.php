<?php

include "db.php";
$result = $conn -> query("Select * from projects");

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
                                <a class="nav-link active" href="home.php" aria-current="page"
                                    >Home
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="insert.php">Insert</a>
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
            <h2>Hello <?php echo $_SESSION['username']; ?> </h2>
            <div class="container">
            
                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-danger border-dark shadow"
                    >
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Project Name</th>
                                <th scope="col">Project Description</th>
                                <th scope="col">Status</th>
                                <th scope="col">Start Date</th>
                                <th scope="col">End Date</th>
                                <th scope="col">Action</th>
                                <th scope="col">Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc ()){ ?>
                            <tr class="">
                                <td><?=$row["id"]?></td>
                                <<td><?=$row["project_name"]?></td>
                                <td><?=$row["project_description"]?></td>
                                <td><?=$row["status"]?></td>
                                <td><?=$row["start_date"]?></td>
                                <td><?=$row["end_date"]?></td>
                                <td> <a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="update.php?id=<?= $row['id'] ?>"
                                    role="button"
                                    >Edit</a
                                >
                                </td>
                                <td> <a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="delete.php?id=<?= $row['id'] ?>"
                                    role="button"
                                    >Delete</a
                                >
                                </td>
                            </tr>
                            <?php 

                            }
                            ?>
                            
                        </tbody>
                    </table>
                </div>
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
