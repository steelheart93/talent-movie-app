$(document).ready(function () {
    var table = $('#movieTable').DataTable({
        searching: false,
        paging: false,
        // Define columns
        columns: [
            { data: "Title" },
            { data: "Year" },
            { data: "Type" },
            {
                data: "Poster",
                render: function (data) {
                    return `<img src="${data}" height="100"/>`;
                }
            },
        ],

        // Get data from API endpoint
        ajax: {
            url: "https://www.omdbapi.com/?s=avengers&apiKey=fc59da33",
            dataSrc: "Search"
        }
    });

    // Function to update data in the table
    function updateTable(url) {
        // Clear current rows in the table
        table.clear().draw();

        // Make the API request
        $.ajax({
            url: url,
            success: function (response) {
                // Add rows to the table
                table.rows.add(response.Search).draw();

                // Get values from form fields
                var sortBy = $('#sort-by').val();
                var sortOrder = $('#sort-order').val();

                table.order([sortBy, sortOrder]).draw();
            }
        });
    }

    // Event listener for form submit
    $('form').submit(function (event) {
        event.preventDefault(); // Prevent default form submission behavior

        // Get values from form fields
        var title = $('#title-search').val();
        var year = $('#year-filter').val();


        // Construct the API URL with form field values
        var url = `https://www.omdbapi.com/?s=${title}&apikey=fc59da33`;

        if (year) {
            url += `&y=${year}`;
        }

        // Update the table with the API response
        updateTable(url);
    });

    // Event listener for update button
    $('#updateButton').click(function () {
        table.ajax.reload();
    });
});
