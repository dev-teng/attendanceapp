function loadDepartmentData() {
    $.get("../crud/get_department.php", function(data){
        console.log("Response Data:", data) // Log the raw response for deubuging

        if (data && Array.isArray(data)) {
            // sort the employees alphabetically by name
            data.sort(function(a, b){
                const nameA = a.department_name.toUpperCase(); // ignore upper and lowercase
                const nameB = b.department_name.toUpperCase(); // ignore upper and lowercase
                if (nameA < nameB) {
                    return -1; // a comes first
                }
                if (nameA > nameB) {
                    return 1; // b comes first
                }
                return 0; // department names must be equal
            });

            let departmentRow = "";
            if (data.length === 0) {
                departmentRow = `<div class="text-center m-5"><h5>-- No Department Found --</h5></div>`;
            } else {
                //loop through each department and create a table row
                data.forEach((department) => {
                    departmentRow +=`<div class="border border-3 border-dark bg-light d-flex justify-content-between align-items-center p-3 m-5 rounded shadow">
                                        <div>
                                            <a class="link-offset-2 link-underline link-underline-opacity-0" href="section.php?dept_id=${department.department_id}">
                                                <h3 class="mt-3 ps-3">${department.department_name}</h3>
                                            </a>
                                        </div>
                                        
                                        <div>
                                            <button class="btn btn-success">Edit</button>
                                            <button class="btn btn-danger">Delete</button>
                                        </div>
                                    </div>`;
                });
            }
            // Insert the generated rows into the table body
            $("#departmentList").html(departmentRow);

        }else {
            console.error("Unexpected data format:", data);
            $("#departmentList").html("<tr><td colspan='3' class='text-center'>Error loading departments</td></tr>");
        }
    });
}

$(document).ready(function(){
    loadDepartmentData();

    $("#departmentForm").submit(function(e){
        e.preventDefault(); // prevent the default form submission

        $.ajax({
            url: "../crud/add_department.php",
            type: "POST",
            dataType: "json", // Expect JSON response from the server
            data: {
                departmentName: $("#departmentName").val(),
                departmentId: $("#departmentId").val()
            },
            success: function(response){
                console.log("Response from server:", response); // Log the response for debugging

                //Check if the response is valid and has success field
                if (response.success) {
                    $("#departmentMessage").html('<div class="alert alert-success text-center">' + response.message + '</div>');
                    $("#departmentForm")[0].reset(); // Reset the form fields
                    loadDepartmentData(); // Reload the department list
                }else {
                    $("#departmentMessage").html('<div class="alert alert-danger">' + response.message + '</div>');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("AJAX error details:", textStatus, errorThrown);
                console.error("Raw response:", jqXHR.responseText);
                $("#departmentMessage").html('<div class="alert alert-danger text-center">An error occurred while adding the department. Please try again.</div>');
            }

        });
    });
});