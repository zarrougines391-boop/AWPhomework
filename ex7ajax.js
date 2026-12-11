$(document).ready(function() {

    $("#studentSelect").change(function() { //detects when student changes

        let studentId = $(this).val();

        if (studentId === "") {
            $("#studentInfo").html("");
            return;
        }

        $.ajax({ //sends a request to the server

            url: "get_student.php",

            type: "GET", //retreives info

            data: { id: studentId }, //sends the student id

            success: function(response) { //recieve the response

                $("#studentInfo").html(response); //displays info without reloading the page

            },

            error: function() {

                $("#studentInfo").html(
                    "Error loading student information"
                );

            }

        });

    });

});