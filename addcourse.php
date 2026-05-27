<?php
include "db.php";
if(!isset($_SESSION['id'])){
    header("Location:login.php");
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
   
    $coursename=$_POST['coursename'];
    $image_name=$_FILES['image']['name'];
    $user_id=$_SESSION['id'];
    $description=$_POST['description'];
    $duration=$_POST['duration'];
    move_uploaded_file($_FILES['image']['tmp_name'],"uploads/$image_name");

    $sql=$conn->prepare("insert into courses1 (coursename,image,id,description,duration) values (?,?,?,?,?)");
    $sql->bind_param('ssiss',$coursename,$image_name,$user_id,$description,$duration);
    if($sql->execute()){
        header("Location:viewcourse.php");    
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
                                <a class="nav-link" href="#">Export data course</a>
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
        <main>
            <h2 class="text-center mt-3">Add course</h2>
             <div


                class="container col-8 mt-3 shadow rounded p-3 "
             >
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="" class="form-label">Coursename</label>
                        <input
                            type="text"
                            class="form-control"
                            name="coursename"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Choose file</label>
                        <input
                            type="file"
                            class="form-control"
                            name="image"
                            id=""
                            placeholder=""
                            aria-describedby="fileHelpId"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Duration</label>
                        <input
                            type="text"
                            class="form-control"
                            name="duration"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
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
