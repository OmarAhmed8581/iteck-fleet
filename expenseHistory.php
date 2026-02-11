<?php $title = "Expense History"; ?>
<?php include 'include/header.php'; ?>

<body>
    <?php include 'components/LargeLoader.php'; ?>
    <?php include 'components/miniLoader.php'; ?>
    <div class="container">
        <?php include 'include/menu.php'; ?>
        <section class="home">
            <?php include 'include/nav.php'; ?>
            <div class="mt-3 expHistContainer">
                <form class="needs-validation row container" style="font-size:0.85rem" novalidate=""
                    id="ExpenseHistoryForm">
                    <div class="form-group mb-3 col-md-6">
                        <label for="" class="mb-2">Select Vehicle
                        </label>
                        <select class="select-multiple select-multiple-5" aria-label="Select Vehicle's"
                            multiple="multiple" required id="expHistoryVehId" name="expHistoryVehId[]"
                            placeholder="Select Vehicle's">
                        </select>
                    </div>
                    <div class="form-group mb-3 col-md-6">
                        <label for="" class="mb-2">Date Range
                        </label>
                        <input type="text" id="daterange" autocomplete="off" class="form-control p-1" name="daterange" required
                            placeholder="Select date range" />
                    </div>
                </form>
                <div class="text-end mb-4">
                    <button type="button" id="getExpenseDataBtn" class="btn theme-button"
                        onclick="expenseHistoryFormHandler()">Get Expense Data</button>
                </div>
                <div id="expenseHistoryTableContainer">
                    <table class="table" id="maintenanceExpenseTable" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Vehicle Reg</th>
                                <th>Service Type</th>
                                <th>Invoice Amount</th>
                                <th>Invoice Document</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
        </section>
        <?php include 'include/scripts.php'; ?>
        <?php include 'components/modal.php'; ?>
</body>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        handleLoader('flex'); // 
        setTimeout(() => {
        // Now safe to call handleLoader
        maintenanceExpenseCheck = true;
        populateVehicles('expHistoryVehId');
        handleDuration('daterange');
        $('.select-multiple-5').multipleSelect({ selectAll: true, filter: true }).multipleSelect('refresh');
        handleLoader('none'); // example
        }, 3000); // 1500 milliseconds = 1 seconds

    });
</script>

</html>