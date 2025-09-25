<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="student_attendance.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Department</title>
</head>
<body>
    <main>
      <!-- Navigation -->
        <nav class="navbar navbar-expand-md navbar-light bg-light shadow m-3 rounded">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Attendance System</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-between" id="navMenu">
                    <ul class="navbar-nav mb-2 mb-md-0 mt-2">
                        <li class="nav-item bg-danger-subtle rounded">
                            <a class="nav-link active" href="department.php">DEPARTMENT</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="section.php">SECTION</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="student_attendance.php">STUDENT ATTENDANCE</a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center">
                        <img src="" alt="" class="rounded-circle me-2 profile-img">
                        <p class="mb-0 me-3">Sung jinWoo</p>
                        <button class="btn btn-dark">Logout</button>
                    </div>
                </div>
            </div>
        </nav>
        <div>
            <form id="departmentForm" action="../crud/add_department.php" method="POST" class="d-flex flex-column align-items-center mt-3 p-4 mx-auto">
                <div class="mb-3 border border-dark border-3 rounded p-5">
                    <label for="departmentName" class="form-label">Department Name</label>
                    <input type="text" class="form-control" id="departmentName" name="departmentName" placeholder="Enter Department Name" required>
                    <div class="mt-3 d-flex">
                        <button class="btn btn-dark ms-auto">+Add</button>
                    </div>
                    
                </div>
            </form>

            <div class="text-center" id="departmentMessage"></div>

            <div>
                <h2 class="text-center">Department List</h2>
            </div>
            
            <div id="departmentList" class="m-5"> </div>
                <!-- Department list will be populated here -->
    </main>
    


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="../crud/department.js"></script>
</body>
</html>