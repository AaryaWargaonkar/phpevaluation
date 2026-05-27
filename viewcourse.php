<?php
include "db.php";
if(! isset($_SESSION['id'])){
    header("Location:login.php");

}

$result=$conn->query("select courses1.*,user.name from courses1 join user on courses1.user_id=user.id");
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
        <style>
            .card-img-top{
             height: 200px;
}
       

        </style>
    </head>

    <body>
        <header>
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <a class="navbar-brand" href="#">Student Management System</a>
                    

                    
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Home
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="addcourse.php">Add course</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="viewcourse.php">View course</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="csv.php">Export data course</a>
                            </li>

                         
                            <a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="logout.php"
                                role="button"
                                >Logout</a
                            >
                            
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
    
            
        </header>
        <main>
            <div
                class="container"
            >
           
                <div
                    class="row justify-content-center align-items-center g-2"
                ><?php while($row=$result->fetch_assoc()){?> 
                    <div class="col-3"><div class="card">
                        <img class="card-img-top" src="uploads/<?=$row['image']?>" alt="Title" />
                        <div class="card-body">
                            
                            <h4 class="card-title"><?=$row['coursename']?></h4>
                            <p class="card-text"><?=$row['description']?></p>
                            <p class="card-text"><?=$row['duration']?></p>
                            <?php if($_SESSION['id']==$row['user_id']) {?>
                            <a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="edit.php?id=<?=$row['id']?>"
                                role="button"
                                >Edit</a
                            >
                            <a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="delete.php?id=<?=$row['id']?>"
                                role="button"
                                >Delete</a
                            >
                            <?php } ?>
                            
                        </div>
                    </div>
                    
                </div>
                <?php } ?>
</div>
                    
                </div>
                
                                 
            </div>

            <table border="1">
                <tr>
                    <td>Course</td>
                    <td>Description</td>
                    <td>Duration</td>
                    <td>action</td>
                    <td>action</td>
                </tr>
                <?php while($row=$result->fetch_assoc()){?>
                <tr>
                    <td><?php $row['coursename']?></td>
                    <td><?php $row['description']?></td>
                    <td><?php $row['duration']?></td>
                    <td><a
                        name=""
                        id=""
                        class="btn btn-primary"
                        href="edit.php?id=<?= $row['id']?>"
                        role="button"
                        >edit</a
                    >
                    </td>
                    <td><a
                        name=""
                        id=""
                        class="btn btn-primary"
                        href="delete.php?id=<?= $row['id']?>"
                        role="button"
                        >delete</a
                    ></td>
                </tr>
            </table>
            <?php } ?>
            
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
