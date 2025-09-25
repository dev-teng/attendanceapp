<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="student_attendance.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Section</title>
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
                    <ul class="navbar-nav mb-2 mb-md-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="department.php">DEPARTMENT</a>
                        </li>
                        <li class="nav-item bg-danger-subtle rounded">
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
        
            <div class="d-flex flex-column align-items-center mt-3 p-4 mx-auto">
                <div class="mb-3 border border-dark border-3 rounded p-5">
                    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#secModal">
                        Add Section
                    </button>
                    <div class="modal fade" id="secModal" tabindex="-1" aria-labelledby="secModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="secModalLabel">Section Details</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form id="sectForm">
                                    <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="sectName" class="form-label">Section Name</label>
                                                <input type="text" class="form-control" id="sectName" name="sectName" aria-describedby="emailHelp">
                                            </div>

                                            <div class="input-group mb-3">
                                                <label class="input-group-text" for="departmentSelect">Department</label>
                                                <select class="form-select" name="departmentSelect" id="departmentSelect"></select>
                                            </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" id="submitDept" class="btn btn-primary"  data-bs-dismiss="modal">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>                   
                </div>
            </div>

            

             <div class="text-center" id="sectionMessage"></div>

            <div>
                <h2 class="text-center">Section List</h2>
            </div>
            
            <div class="border border-3 border-dark bg-light d-flex justify-content-between align-items-center p-3 m-5 rounded shadow">
                <table class="table">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th scope="col">#</th>
                            <th scope="col">Section</th>
                            <th scope="col">Department</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody id="sectTable">
                    </tbody>
                </table>
            </div>
    </main>
    


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="../crud/section.js"> </script>
</body>
</html>