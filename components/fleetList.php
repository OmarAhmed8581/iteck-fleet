<style>
    h6.card-title {
        color: var(--text-color);
    }

    p.card-subTitle {
        color: var(--text-color);
        font-size: 12px;
    }

    #slt-group-container .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
        padding: 4px;
        background: red;
    }

    div#fleetlistTable_filter input {
        padding: 0 4px;
    }

    table.dataTable tbody th,
    table.dataTable tbody td {
        line-height: 1.7;
        padding: 8px 10px;
    }
    #fleetlistTable tbody tr:hover {
        cursor: pointer;
        opacity: 0.7;
    }
</style>

<div class="section">
    <div class="card main-card py-2">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="">
                <h6 class="card-title mb-0"><i class="fa-solid fa-table me-1" style="font-size: 18px;color: #58D68D;"></i> Fleet Live Status </h6>
                <p class="card-subTitle mb-2">Live Status Of <span class="vehicleNumber" style="color: #58D68D;">All Vehicle</span></p>
            </div>
            <div>
                <div style="max-width: 200px;min-width: 200px" id="slt-group-container">
                    <select name="" id="slt-group" class="form-select select2Box">
                        <option value="all">All Group's</option>

                    </select>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div style='overflow-y:auto;width:100%'>

            <table class="table w-100 text-color"
                id="fleetlistTable" style="min-width: 100%;font-size: 12px;">
                <thead style="background-color: var(--primary-color-light);">
                    <tr>
                        <th>S.No</th>
                        <th style="display: none;">VehicleId</th>
                        <th style='min-width:80px;'>Reg No</th>
                        <th style='min-width:100px;'>Username</th>
                       
                        <th style='min-width:190px;'>Location</th>
                        <th style='min-width:80px;'>Speed</th>
                        <th style='min-width:80px;'>Ignition</th>
                        <th style='min-width:80px;'>Power Voltages</th>
                        <th style='min-width:80px;'>GPSTime</th>

                    </tr>
                </thead>
                <tbody id="vdTbody">
                    <!-- Rows will be dynamically populated -->
                </tbody>
            </table>
            
            </div>
        </div>
    </div>
</div>

<script>
    // document.addEventListener("DOMContentLoaded", function() {
    //     setTimeout(() => {

    //         function populateTable() {
    //             $.ajax({
    //                 url: 'data/getTotalList.json',
    //                 type: 'get',
    //                 success: function(resp) {
    //                     // console.log(resp.total);
    //                     let row = ""
    //                     Object.values(resp).forEach((item, index) => {
    //                         row += `
    //                     <tr>
    //                         <td>${index + 1}</td> <!-- Serial number -->
    //                         <td style="display: none;">${item.V_ID || '-'}</td> <!-- V_ID -->
    //                         <td>${item.VEH_REG || '-'}</td> <!-- Vehicle Registration -->
    //                         <td>${item.FNAME || '-'}</td> <!-- Location -->
    //                         <td>${item.location || '-'}</td> <!-- First Name -->
    //                         <td>${item.speed || '-'}</td> <!-- Last Name -->
    //                         <td>${item.ign == 0 ? 'OFF' : 'ON' || '-'}</td> <!-- Ignition Status -->
    //                         <td>${item.GPStime || '-'}</td> <!-- Status -->
    //                     </tr>
    //                 `;
    //                     });
    //                     initializeDataTable(`fleetlistTable`, row);

    //                 }
    //             })
    //         }
    //         populateTable();
    //     }, 1500); // 1500 milliseconds = 1 seconds

    // });
</script>