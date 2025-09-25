//This function extracts the value of the dept_id parameter from the current page's URL and returns it as a number (integer). //
//If the parameter is missing or invalid, it returns null.
function getDeptIdFromURL() {
    const params = new URLSearchParams(window.location.search);
    const deptId = params.get('dept_id'); // Get the value of 'dept_id' from the URL
    return deptId && !isNaN(deptId) ? parseInt(deptId) : null; //If not present, it returns null.
}

const selectedDeptId = getDeptIdFromURL();

function loadDeptOptions() {
    $.ajax({
        url: '../crud/dept_option.php',
        method: 'GET',
        dataType: 'json',
        success: function (data) {
            let optionsHTML = '';
            data.forEach(option => {
                optionsHTML += `<option value="${option.value}">${option.text}</option>`;
            });
            $('#departmentSelect').html(optionsHTML);
        },
        error: function () {
            $('#departmentSelect').html('<option disabled>Error loading departments</option>');
        }
    });
}

function loadSectTable(deptId = null) {
    console.log("Loading sections for department ID:", deptId); // Debugging
    $.ajax({
        url: '../crud/get_section.php',
        method: 'GET',
        data: deptId ? { dept_id: deptId } : {},
        success: function (data) {
            $('#sectTable').html(data)
        }
    });
}

$(document).ready(function () {
    loadSectTable(selectedDeptId);
    loadDeptOptions();
    $("#sectForm").submit(function (e) {
        e.preventDefault(); // prevent the default form submission

        $.ajax({
            url: "../crud/submit_section.php",
            type: "POST",
            dataType: "json",
            data: {
                sectName: $("#sectName").val(),
                departmentSelect: $("#departmentSelect").val()
            },
             success: function(response){
                console.log("Response from server:", response); // Log the response for debugging
                
                if(response.success) {
                    $('#sectionMessage').html('<div class="alert alert-success text-center">' + response.message + '</div>');
                    $('#sectForm')[0].reset(); // Reset the form fields
                    loadSectTable(selectedDeptId); // Reload the section list
                    loadDeptOptions(); // Reload the department options
                } else {
                    $('#sectionMessage').html('<div class="alert alert-danger text-center">' + response.message + '</div>');
                }
             }, 
             error: function () {
                $('#alert').html('<p style="color:red;">An error occurred.</p>');
             }
        });

    });
});