<?php
include "db.php";
if(! isset($_SESSION['id'])){
    header("Location:login.php");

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
            <div
                class="container"
            >
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="0"
                            class="active"
                            aria-current="true"
                            aria-label="First slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="1"
                            aria-label="Second slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="2"
                            aria-label="Third slide"
                        ></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img
                                src="https://cdn.dribbble.com/userupload/43014748/file/original-7c5aac94c05385c799ab6d8c6182df9f.jpg?resize=752x&vertical=center"
                                class="w-100 d-block"
                                alt="First slide"
                            />
                            <div class="carousel-caption d-none d-md-block">
                                <h3>Course1</h3>
                                <p>Comp Science</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://img.freepik.com/free-vector/hand-drawn-online-college-template-design_23-2150574159.jpg"
                                class="w-100 d-block"
                                alt="Second slide"
                            />
                            <div class="carousel-caption d-none d-md-block">
                                <h3>Course2</h3>
                                <p>Data Science</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://img.magnific.com/free-psd/e-learning-banner-design-template_23-2149113592.jpg?semt=ais_hybrid&w=740&q=80"
                                class="w-100 d-block"
                                alt="Third slide"
                            />
                            <div class="carousel-caption d-none d-md-block">
                                <h3>Course3</h3>
                                <p>IT</p>
                            </div>
                        </div>
                    </div>
                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="prev"
                    >
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="next"
                    >
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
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
