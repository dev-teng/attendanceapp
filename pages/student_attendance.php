<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Attendance</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="student_attendance.css" />
</head>
<body>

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
          <li class="nav-item">
            <a class="nav-link active" href="section.php">SECTION</a>
          </li>
          <li class="nav-item bg-danger-subtle rounded">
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

  <!-- Date Picker and Save -->
  <div class="d-flex flex-column flex-md-row justify-content-around align-items-center gap-3 p-3 m-3">
    <input class="p-3 rounded shadow border-0" type="date" />
    <button class="bg-light shadow p-3 rounded border-0">SAVE</button>
  </div>

  <!-- Form and Table Section -->
  <div class="row g-0 d-flex justify-content-center align-items-start m-3">
    <!-- Form -->
    <form class="col-12 col-md-3 border rounded p-4 m-3">
      <div class="ps-3 d-flex">
        <label class="text-nowrap d-flex align-items-center pe-2" for="studentName">Student Name:</label>
        <input id="studentName" class="form-control" type="text" placeholder="Enter Student Name" required />
      </div>
      <div class="ps-3 mt-3 d-flex">
        <button class="btn btn-dark ms-auto">+Add</button>
      </div>
    </form>

    <!-- Student List Table -->
    <div class="col-12 col-md-8 ms-md-4 mt-4">
      <div class="d-flex flex-column align-items-center">
        <h3>Student List</h3>
        <div class="table-responsive">
          <table class="table table-striped text-center">
            <thead class="table-dark">
              <tr>
                <th scope="col">#</th>
                <th scope="col">Student Name</th>
                <th scope="col">Department</th>
                <th scope="col">Section</th>
                <th scope="col">Attendance</th>
                <th scope="col">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th scope="row">1</th>
                <td>Vincent Lacerna</td>
                <td>CABEIHM</td>
                <td>MBAN69</td>
                <td>
                  <div class="form-check d-flex justify-content-center align-items-center">
                    <input class="form-check-input" type="checkbox" id="check1" checked />
                  </div>
                </td>
                <td>
                  <button class="btn btn-success btn-sm">Edit</button>
                  <button class="btn btn-danger btn-sm">Delete</button>
                </td>
              </tr>
              <tr>
                <th scope="row">2</th>
                <td>Amish Flores</td>
                <td>CABEIHM</td>
                <td>MBAN69</td>
                <td>
                  <div class="form-check d-flex justify-content-center align-items-center">
                    <input class="form-check-input" type="checkbox" id="check2" checked />
                  </div>
                </td>
                <td>
                  <button class="btn btn-success btn-sm">Edit</button>
                  <button class="btn btn-danger btn-sm">Delete</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
