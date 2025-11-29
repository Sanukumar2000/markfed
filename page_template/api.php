<?php

/**
 * Template Name: API Page
 * @package WordPress
 * @subpackage Twenty_Thirteen
 * @since Twenty Thirteen 1.0
 */


if (isset($_GET['ajax']) && $_GET['ajax'] === 'stock') {

    // Sanitize district
    $district = sanitize_text_field($_GET['district']);

    $username = 'ABAP';
    $password = 'Markfed@_2024';
    $auth = base64_encode("$username:$password");

    $args = array(
        'headers' => array(
            'Authorization' => 'Basic ' . $auth
        )
    );

    $url = "http://oasys-server.markfedflm.com:8001/sap/bc/zmm_stock_a?sap-client=100&dist=$district";

    $response = wp_remote_get($url, $args);

    if (is_wp_error($response)) {
        echo json_encode([]);
        exit;
    }

    // Only output SAP JSON
    echo wp_remote_retrieve_body($response);
    exit;
}


get_header('new');

// Fetch district list from SAP
$username = 'ABAP';
$password = 'Markfed@_2024';
$auth = base64_encode("$username:$password");
$args = array(
    'headers' => array(
        'Authorization' => 'Basic ' . $auth
    )
);
$response = wp_remote_get('http://oasys-server.markfedflm.com:8001/sap/bc/zdist_fi?sap-client=100', $args);
$districts = [];

if (!is_wp_error($response)) {
    $data = wp_remote_retrieve_body($response);
    $districts = json_decode($data);
}
?>

<style>
    .nice-select ul {
        height: 200px;
        overflow: scroll !important;
    }

    .nice-select .option {
        font-size: 14px;
    }

    #pagination {
        margin-top: 20px;
        text-align: center;
    }

    #pagination button {
        padding: 4px 3px;
        margin: 0px;
        border: none;
        cursor: pointer;
        border-radius: 6px;
        font-size: 14px;
        background: #f1f1f1;
        transition: 0.3s;
    }

    #pagination button:hover {
        background: #1e891dff;
        color: #fff;
    }

    #pagination button.active {
        background: #007bff !important;
        color: #fff !important;
    }

    #pagination button.prev-btn,
    #pagination button.next-btn {
        background: #333;
        color: #fff;
        font-weight: bold;
        padding: 6px 13px;
    }
    

    #pagination button.prev-btn:hover,
    #pagination button.next-btn:hover {
        background: #27a91cff;
    }
</style>


<section class="about-markfed about-content-area single-thumb overflow-hidden inc-shape">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="weather-forecast1 mt-5 mb-5 form-select1 show" style="display: flex; gap: 20px; align-items: center;">
                    <label class="form-label" style="width: 120px;">All District:</label>
                    <select id="districtSelectName" class="form-select">
                        <?php
                        if ($districts && is_array($districts)) {
                            foreach ($districts as $district) {
                                echo "<option value='{$district->dist}'>{$district->dist}</option>";
                            }
                        } else {
                            echo "<option value=''>No districts found</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-lg-12 info">
                <div class="allDist" id="dist">
                    <table class="table table-bordered table-striped table-hover" id="stockTable">
                        <thead>
                            <tr>
                                <th>Sl. No.</th>
                                <th>Material</th>
                                <th>Plant</th>
                                <th>Storage location</th>
                                <th>Storage location description</th>
                                <th>Material group</th>
                                <th>Batch no</th>
                                <th>IM Stock</th>
                                <th>Date of last goods receipt</th>
                                <th>MRP New Price</th>
                            </tr>
                        </thead>
                        <tbody id="distTableBody">
                            <tr>
                                <td colspan="10">Select a district to load data</td>
                            </tr>
                        </tbody>
                    </table>

                    <div id="pagination" class="pagination"></div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- <script>
jQuery(document).ready(function($) {

    function loadDistrictStock(district) {
        $("#distTableBody").html("<tr><td colspan='10'>Loading...</td></tr>");

        $.ajax({
            url: "<?php echo get_permalink(); ?>",
            type: "GET",
            data: {
                ajax: "stock",
                district: district
            },
            success: function(response) {
                let data;
                try {
                    data = JSON.parse(response);
                } catch (e) {
                    $("#distTableBody").html("<tr><td colspan='10'>Invalid response from server</td></tr>");
                    return;
                }

                if (!data || data.length === 0) {
                    $("#distTableBody").html("<tr><td colspan='10'>No data found</td></tr>");
                    return;
                }

                let html = "";
                data.forEach(function(row) {
                    html += `
                        <tr>
                            <td>${row.slNo || ''}</td>
                            <td>${row.matnr || ''}</td>
                            <td>${row.werks || ''}</td>
                            <td>${row.lgort || ''}</td>
                            <td>${row.lgortDesc || ''}</td>
                            <td>${row.matkl || ''}</td>
                            <td>${row.charg || ''}</td>
                            <td>${row.clabs || ''}</td>
                            <td>${row.lastGr || ''}</td>
                            <td>${row.tcRebateAfGst || ''}</td>
                        </tr>
                    `;
                });
                $("#distTableBody").html(html);
            },
            error: function() {
                $("#distTableBody").html("<tr><td colspan='10'>Error loading data</td></tr>");
            }
        });


        
    }

    // Load stock when district changes
    $("#districtSelectName").change(function() {
        var district = $(this).val();
        if (district) loadDistrictStock(district);
    });

    // Initial load for first district
    var firstDistrict = $("#districtSelectName").val();
    if (firstDistrict) loadDistrictStock(firstDistrict);

});
</script> -->

<script>
    jQuery(document).ready(function($) {

        const rowsPerPage = 10;
        let currentPage = 1;

        /* -------------------------------
           CREATE PAGINATION BUTTONS
        --------------------------------*/
        function createPagination() {
            const tbody = document.getElementById("distTableBody");
            const rows = tbody.getElementsByTagName("tr");

            const totalPages = Math.ceil(rows.length / rowsPerPage);
            const paginationDiv = document.getElementById("pagination");

            paginationDiv.innerHTML = ""; // remove old buttons

            if (totalPages <= 1) return; // pagination not needed

            // Prev button
            let prevBtn = document.createElement("button");
            prevBtn.innerHTML = "Prev";
            prevBtn.classList.add("prev-btn");
            prevBtn.onclick = function() {
                if (currentPage > 1) showPage(currentPage - 1);
            };
            paginationDiv.appendChild(prevBtn);

            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                let btn = document.createElement("button");
                btn.innerHTML = i;
                btn.onclick = function() {
                    showPage(i);
                };
                paginationDiv.appendChild(btn);
            }

            // Next button
            let nextBtn = document.createElement("button");
            nextBtn.innerHTML = "Next";
            nextBtn.classList.add("next-btn");
            nextBtn.onclick = function() {
                if (currentPage < totalPages) showPage(currentPage + 1);
            };
            paginationDiv.appendChild(nextBtn);
        }

        /* -------------------------------
           SHOW PAGE FUNCTION
        --------------------------------*/
        function showPage(page) {
            const tbody = document.getElementById("distTableBody");
            const rows = tbody.getElementsByTagName("tr");

            currentPage = page;

            const start = (page - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            for (let i = 0; i < rows.length; i++) {
                rows[i].style.display = (i >= start && i < end) ? "" : "none";
            }

            highlightActiveButton();
        }

        /* -------------------------------
           MARK SELECTED PAGE ACTIVE
        --------------------------------*/
        function highlightActiveButton() {
            const paginationDiv = document.getElementById("pagination");
            const buttons = paginationDiv.getElementsByTagName("button");

            for (let i = 0; i < buttons.length; i++) {
                buttons[i].classList.remove("active");
            }

            // Button index: Prev = 0, Pages start from 1
            if (buttons[currentPage]) {
                buttons[currentPage].classList.add("active");
            }
        }

        /* -------------------------------
           AJAX — Load SAP Stock Data
        --------------------------------*/
        function loadDistrictStock(district) {
            $("#distTableBody").html("<tr><td colspan='10'>Loading...</td></tr>");

            $.ajax({
                url: "<?php echo get_permalink(); ?>",
                type: "GET",
                data: {
                    ajax: "stock",
                    district: district
                },
                success: function(response) {
                    let data;
                    try {
                        data = JSON.parse(response);
                    } catch (e) {
                        $("#distTableBody").html("<tr><td colspan='10'>Invalid response</td></tr>");
                        return;
                    }

                    if (!data || data.length === 0) {
                        $("#distTableBody").html("<tr><td colspan='10'>No data found</td></tr>");
                        return;
                    }

                    let html = "";
                    data.forEach(function(row) {
                        html += `
                        <tr>
                            <td>${row.slNo || ''}</td>
                            <td>${row.matnr || ''}</td>
                            <td>${row.werks || ''}</td>
                            <td>${row.lgort || ''}</td>
                            <td>${row.lgortDesc || ''}</td>
                            <td>${row.matkl || ''}</td>
                            <td>${row.charg || ''}</td>
                            <td>${row.clabs || ''}</td>
                            <td>${row.lastGr || ''}</td>
                            <td>${row.tcRebateAfGst || ''}</td>
                        </tr>
                    `;
                    });

                    $("#distTableBody").html(html);

                    // Call pagination AFTER data loads
                    createPagination();
                    showPage(1);
                },
                error: function() {
                    $("#distTableBody").html("<tr><td colspan='10'>Error loading data</td></tr>");
                }
            });
        }

        // When district selection changes
        $("#districtSelectName").change(function() {
            const district = $(this).val();
            if (district) loadDistrictStock(district);
        });

        // Auto-load first district
        const firstDistrict = $("#districtSelectName").val();
        if (firstDistrict) loadDistrictStock(firstDistrict);

    });
</script>



<?php get_footer(); ?>