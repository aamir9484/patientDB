<?php
    require_once 'include/head.php';
	session();
	include_once 'include/navbar.php';

    function convertToUrduDigits($input) {
    $western = ['0','1','2','3','4','5','6','7','8','9'];
    $urdu    = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
    return str_replace($western, $urdu, $input);
}

$todayUrdu = convertToUrduDigits(date('d-m-Y'));

?>      
<div class="row profile py-3 mt-1 align-items-center justify-content-center">
    <div class="col-6">
        <div class="row">
            <div class="col-md-12">
                <textarea rows="5" placeholder="یہاں لکھیں۔۔۔۔۔۔" class="p-3 form-control urdu" name="m_name"  required autofocus></textarea>
            </div>
        </div>
    </div>
</div>

<div class="row profile justify-content-center">
    <div class="col-md-6 mb-2">
        <div class="card card-body border-0 full-shadow mb-3">
            <div id="report">
                <div class="row">
                    <div class="col-md-12 mb-1">
                        <div class="datef text-right urdu h5">
                            تاریخ: <span class="mr-3"><?php echo $todayUrdu; ?></span>
                        </div>

                        <div class="Nc text-left mb-1 border-bottom h6">
                            <div id="medicineOutput" class="text-capitalize mt-1 urdu"></div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
<div class="row justify-content-center mb-2">
    <div class="col-md-6 text-left">
        <button type="button" class="btn btn-warning btn-sm px-4 py-2 full-shadow mr-2 urdu" onclick="printReceipt()">پرنٹ</button>
        <button type="button" class="btn btn-danger btn-sm px-4 py-2 full-shadow reset urdu">خالی کریں</button>
    </div>
</div>

<script>
   
    document.addEventListener("DOMContentLoaded", function () {
        const textarea = document.querySelector('textarea[name="m_name"]');
        const outputDiv = document.getElementById('medicineOutput');
        const resetBtn = document.querySelector('.reset');

        // When Tab is pressed, split lines and display them
        textarea.addEventListener("keydown", function (e) {
            if (e.key === "Tab") {
                e.preventDefault();
                const lines = textarea.value.trim().split('\n');
                const cleanLines = lines.filter(line => line.trim() !== "");

                outputDiv.innerHTML = "";

                cleanLines.forEach(name => {
                    const lineDiv = document.createElement("div");
                    lineDiv.textContent = name.trim();
                    outputDiv.appendChild(lineDiv);
                });
            }
        });

        // Clear textarea and output
        resetBtn.addEventListener("click", function () {
            textarea.value = "";
            outputDiv.innerHTML = "";
            textarea.focus();
        });
    });

    // Print with local Urdu font support
    function printReceipt() {
        const printWindow = window.open('', '_blank', 'width=800,height=600');
        const receiptContent = document.getElementById('report').innerHTML;

        printWindow.document.write(`
            <!DOCTYPE html>
            <html lang="ur" dir="rtl">
            <head>
                <meta charset="UTF-8">
                <title>پرنٹ</title>
                <style>
                    body {
                        margin: 0;
                        padding: 10px;
                        font-family: 'Jameel Noori Nastaleeq', 'Arial', sans-serif;
                        font-size: 20px;
                        direction: rtl;
                        width: 75mm;
                    }
                    .Nc {
                        font-size: 20px;
                        margin-bottom: 5px;
                        text-align: right;
                    }
                    .datef {
                        font-size: 14px;
                        text-align: left;
                        margin-bottom: 10px;
                    }
                </style>
            </head>
            <body>
                ${receiptContent}
            </body>
            </html>
        `);

        printWindow.document.close();
        printWindow.onload = function () {
            printWindow.print();
        };
    }
</script>


<?php
    include 'include/footer.php';
?>