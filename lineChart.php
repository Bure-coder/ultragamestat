<?php require_once('module\header.php'); ?>

<?php 

    $getGame = "SELECT  useractivity.TotalTime, usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum, 
                        MONTHNAME(StartDate) as month, YEAR(StartDate) as year, COUNT(DISTINCT usergame.USERGAME_ID) as GameCount
                    FROM useractivity 
                    LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
                    LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
                    LEFT JOIN series ON game.SERIES_ID = series.SERIES_ID
                    WHERE ( useractivity.StartDate >= DATE_ADD(CURDATE(), INTERVAL -1 YEAR) ) $platIdAnd $seriesIdAnd
                    GROUP BY usergame.GAME_ID
                    ORDER BY TimeSum Desc
                    LIMIT 10
                    ";

    $resultGame = mysqli_query($connect, $getGame);

?>

<?php

   /* while($row = mysqli_fetch_array($resultGame)){

        $getGameMonth = "SELECT   usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum, MONTH(StartDate) as MonthNum, 
                        MONTHNAME(StartDate) as month, YEAR(StartDate) as year
            FROM useractivity 
            LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
            LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
            LEFT JOIN series ON game.SERIES_ID = series.SERIES_ID
            WHERE   usergame.GAME_ID = '".$row['GAME_ID']."' $platIdAnd $seriesIdAnd
            GROUP BY year, month
            ORDER BY StartDate Desc
            ";
        $resultGameMonth = mysqli_query($connect, $getGameMonth);
        //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
        
        echo '<div>'.$row['GameName'].' - '.($row['TimeSum']/60).'</div>';

        while($rowGameMonth = mysqli_fetch_array($resultGameMonth)){
            echo '<div>'.$rowGameMonth['GameName'].' - '.round(($rowGameMonth['TimeSum']/3600), 2)
 .' - '.$rowGameMonth['month'].$rowGameMonth['year'].'</div>';
            echo '{ x: new Date('.$row['year'].', '.($rowGameMonth['MonthNum']-1).', 1), y: '.round(($rowGameMonth['TimeSum']/3600), 2).' }';
            if(count($rowGameMonth) != $rowCount){
                echo ',<br/>';
            }
            $rowCount ++;
        }

    }*/
?>

<link rel="stylesheet" media="all" href="css/pureChart.css">


    <script type="text/javascript">
        window.onload = function () {
            var chart = new CanvasJS.Chart("chartContainer", {
                title: {
                    text: "Most played",
                    fontSize: 30
                },
                animationEnabled: true,
                axisX: {
                    gridColor: "Silver",
                    tickColor: "silver",
                    valueFormatString: "MMM YYYY"
                },
                toolTip: {
                    shared: true
                },
                theme: "theme1",
                axisY: {
                    gridColor: "Silver",
                    tickColor: "silver"
                },
                legend: {
                    verticalAlign: "center",
                    horizontalAlign: "right"
                },
                data: [
                
                    <?php

                        while($row = mysqli_fetch_array($resultGame)){

                            $getGameMonth = "SELECT   usergame.GAME_ID, game.Name as GameName, SUM(useractivity.TotalTime) as TimeSum, MONTH(StartDate) as MonthNum, MONTHNAME(StartDate) as month, YEAR(StartDate) as year
                                FROM useractivity 
                                LEFT JOIN usergame ON useractivity.USERGAME_ID = usergame.USERGAME_ID
                                LEFT JOIN game ON usergame.GAME_ID = game.GAME_ID
                                LEFT JOIN series ON game.SERIES_ID = series.SERIES_ID
                                WHERE     ( useractivity.StartDate >= DATE_ADD(CURDATE(), INTERVAL -1 YEAR) ) AND usergame.GAME_ID = '".$row['GAME_ID']."' $platIdAnd $seriesIdAnd
                                GROUP BY year, month
                                ORDER BY StartDate Desc
                                ";
                            $resultGameMonth = mysqli_query($connect, $getGameMonth);

                            $rowCount = 1;

                            echo '{
                                    type: "line",
                                    showInLegend: true,
                                    name: "'.$row['GameName'].'",
                                    color: "#'.rand(0,9).rand(0,9).'B2AA",
                                    lineThickness: 2,

                                    dataPoints: [';

                            while($rowGameMonth = mysqli_fetch_array($resultGameMonth)){
                                echo '{ x: new Date('.$rowGameMonth['year'].', '.($rowGameMonth['MonthNum']-1).', 1), y: '.round(($rowGameMonth['TimeSum']/3600), 2).' }';
                                if(count($rowGameMonth) != $rowCount){
                                    echo ',';
                                }
                                $rowCount ++;
                            }

                            echo ']
                              },';

                        }
                    ?>

                    {
                        type: "line",
                        showInLegend: false,
                        lineThickness: 2,
                        name: "",
                        markerType: "square",
                        color: "#F08080",
                        dataPoints: [ ]
                    }
                    
                ],
                legend: {
                    cursor: "pointer",
                    itemclick: function (e) {
                        if (typeof (e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
                            e.dataSeries.visible = false;
                        }
                        else {
                            e.dataSeries.visible = true;
                        }
                        chart.render();
                    }
                }
            });

            chart.render();
        }
    </script>
    <script src="js/canvas/canvasjs.min.js"></script>

   <div id="chartContainer" style="height: 400px; width: 100%;"> </div>


