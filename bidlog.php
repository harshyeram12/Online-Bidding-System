<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bidding Log</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Tahoma;
            font-size: 9pt;
        }
        #demoTable thead th {
            white-space: nowrap;
            overflow-x:hidden;
            padding: 10px;
        }
        #demoTable tbody td {
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
            require("db.php");
            $id = $_GET['id'];
            $pname = mysqli_query($conn, "SELECT * FROM products WHERE productid='$id'") or die(mysqli_error($conn));
            $pnamea = mysqli_fetch_array($pname);
        ?>
        <h5 class="text-center mt-4"><?php echo $pnamea['prodname']; ?> Bidding Log</h5>
        <div id="bodycon">
            <table id="demoTable" class="table table-bordered mt-4">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">Bidder</th>
                        <th scope="col">Date of Bid Placed</th>
                        <th scope="col">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $prodid = $_GET['id'];
                        $query = mysqli_query($conn, "SELECT * FROM bidreport LEFT JOIN member ON member.memberid = bidreport.bidder LEFT JOIN products ON products.productid = bidreport.productid WHERE products.productid = '$prodid'") or die(mysqli_error($conn));
                        while ($prod = mysqli_fetch_array($query)) {
                            echo 
                            "<tr>
                                <td>".$prod['firstname']."</td>
                                <td>".$prod['biddatetime']."</td>
                                <td>₹".$prod['bidamount']."</td>
                            </tr>";
                        }
                    ?>
                </tbody>
                <tfoot class="nav">
                    <tr>
                        <td colspan=7>
                            <div class="pagination"></div>
                            <div class="paginationTitle">Page</div>
                            <div class="selectPerPage"></div>
                            <div class="status"></div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div> <!-- container -->

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- jQuery for jTPS -->
    <script src="administrator/jTPS/jquery.js"></script>

    <!-- jTPS script -->
    <script src="administrator/jTPS/jTPS.js"></script>

    <script>
        $(document).ready(function () {
            $('#demoTable').jTPS({
                perPages:[5, 12, 15, 50, 'ALL'],
                scrollStep: 1,
                scrollDelay: 30,
                clickCallback: function() {
                    var table = '#demoTable';
                    document.cookie = 'jTPS=sortasc:' + $(table + ' .sortableHeader').index($(table + ' .sortAsc')) + ',' + 'sortdesc:' + $(table + ' .sortableHeader').index($(table + ' .sortDesc')) + ',' + 'page:' + $(table + ' .pageSelector').index($(table + ' .hilightPageSelector')) + ';';
                }
            });

            var cookies = document.cookie.split(';');
            for (var ci = 0, cie = cookies.length; ci < cie; ci++) {
                var cookie = cookies[ci].split('=');
                if (cookie[0] == 'jTPS') {
                    var commands = cookie[1].split(',');
                    for (var cm = 0, cme = commands.length; cm < cme; cm++) {
                        var command = commands[cm].split(':');
                        if (command[0] == 'sortasc' && parseInt(command[1]) >= 0) {
                            // Do something
                        } else if (command[0] == 'sortdesc' && parseInt(command[1]) >= 0) {
                            $('#demoTable .sortableHeader:eq(' + parseInt(command[1]) + ')').click().click();
                        } else if (command[0] == 'page' && parseInt(command[1]) >= 0) {
                            $('#demoTable .pageSelector:eq(' + parseInt(command[1]) + ')').click();
                        }
                    }
                }
            }

            $('#demoTable tbody tr:not(.stubCell)').bind('mouseover mouseout', function(e) {
                e.type == 'mouseover' ? $(this).children('td').addClass('hilightRow') : $(this).children('td').removeClass('hilightRow');
            });
        });
    </script>
</body>
</html>
