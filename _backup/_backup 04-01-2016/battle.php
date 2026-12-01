<?php require_once('module\header.php'); ?>

<style type="text/css">

#battleGrid a{ color:#FFF;}
#battleGrid td{ background:none; border:1px solid #000; height:100px; width:98px; padding:0;}

#grid{ background:#CCC; position:relative; float:left;}
.player{ background:#009; border:1px solid #000; display:block; height:98px; width:98px; opacity:0.7; position:absolute; top:0; left:300px; z-index:2;}
.range{ background:#009; display:block; height:98px; width:98px; opacity:0.5; }
.rangeAtt{ background:#900; display:block; height:98px; width:98px; opacity:0.5; position:relative; z-index:3; }

#test{ float:left; margin-left:15px;}
#popAction{ border:1px solid #000; border-radius:4px; float:left; margin-left:15px; padding:10px 10px 5px; width:180px; min-height:100px; text-align:center;}
#popAction a{ background:#77F; border-radius:4px; display:block; font-family: Arial; padding:8px; margin-bottom:7px; text-transform:uppercase; }
#popAction a:hover{ color:#FFF;}
#popAction a.btOff{ background:#CCC;}
#popAction a.btOff:hover{ color:000;}

#popConfirmMove{ border:1px solid #000; display:none; border-radius:4px; float:left; margin-left:15px; padding:10px; width:180px; height:100px; text-align:center;}
#popConfirmMove a{ border-radius:4px; display:block; float:left; font-family: Arial; padding:8px; margin:30px 0 0 0; text-transform:uppercase;}
#popConfirmMove .btConfirm{ background:#6E3;}
#popConfirmMove .btCancel{ background:#F34; float:right;}

.playerStat{ background:#CCC; border:1px solid #000; border-radius:4px; display:none; margin-left:15px; padding:10px; width:250px; height:200px; text-align:center; position:absolute; top:320px; right:100px; }
.playerStat.activePlayer{ display:block; top:auto;}

</style>

<?php 
	$getGrid = "SELECT * FROM battlegrid ORDER BY BATTLEGRID_ID ASC";
	$resultGrid = mysql_query($getGrid);
	$resultGridRange = mysql_query($getGrid);
	$resultGridMove = mysql_query($getGrid);
	
	$resultGridAtt = mysql_query($getGrid);
	$resultGridRangeAtt = mysql_query($getGrid);
	
	$getChar = "SELECT * FROM battlechar 
				LEFT JOIN battlegrid ON battlechar.BATTLEGRID_ID = battlegrid.BATTLEGRID_ID
				ORDER BY TurnDelay ASC";
				
	$getCharTurn = "SELECT * FROM battlechar 
				LEFT JOIN battlegrid ON battlechar.BATTLEGRID_ID = battlegrid.BATTLEGRID_ID
				WHERE	battlechar.Turn = 1
				ORDER BY TurnDelay ASC";
	
	$resultChar = mysql_query($getCharTurn);
	$rowChar = mysql_fetch_array($resultChar);
	
	$resultCharPos = mysql_query($getChar);
	$resultCharPos2 = mysql_query($getChar);
	$resultCharInfo = mysql_query($getChar);
	$resultCharTest = mysql_query($getChar);
	
	if(isset($_POST['setUpdateMove']) && $_POST['setMoveID'] > 0 ){
	
		$queryEdit = "UPDATE battlechar SET BATTLEGRID_ID = '".$_POST['setMoveID']."', MoveLeft = 0, TurnDelay = '".$_POST['setDelay']."' WHERE BATTLECHAR_ID = '".$_POST['setCharID']."' ";
		$resultEdit = mysql_query($queryEdit);
		
		header("Location:battle.php");
	}elseif(isset($_POST['setUpdateMove']) && $_POST['setEndTurn'] == 1 ){
	
		$queryEdit = "UPDATE battlechar SET MoveLeft = 3, Turn = 0, TurnDelay = '".$_POST['setDelay']."' WHERE BATTLECHAR_ID = '".$_POST['setCharID']."' ";
		$resultEdit = mysql_query($queryEdit);
		
		$getCharNewTurn = "SELECT * FROM battlechar		ORDER BY TurnDelay ASC";
		$resultCharNewTurn = mysql_query($getCharNewTurn);
		$rowCharNewTurn = mysql_fetch_array($resultCharNewTurn);
		
		//Change Turn
		$queryEdit = "UPDATE battlechar SET Turn = 1 WHERE BATTLECHAR_ID = '".$rowCharNewTurn['BATTLECHAR_ID']."' ";
		$resultEdit = mysql_query($queryEdit);
		
		header("Location:battle.php");
	}
	
?>

<script type="text/javascript">
	$(document).ready(function(){
		playerX=<?php echo $rowChar['PosX']; ?>;
		playerY=<?php echo $rowChar['PosY']; ?>;
		playerMove=1;
		$(".range").hide();
		$(".rangeAtt").hide();
		$('#setCharID').val('<?php echo $rowChar['BATTLECHAR_ID']; ?>');
		<?php if($rowChar['MoveLeft'] == 0){ echo '$("#btMove").addClass("btOff");'; } ?>
		
		<?php 
			$count=1;
			while($row = mysql_fetch_array($resultCharPos)){ 
				//echo '$playerID'.$count.'='.$row['BATTLECHAR_ID'].';';
				echo '$("#player'.$row['BATTLECHAR_ID'].'").css({"top":"'.$row['PosY'].'00px","left":"'.$row['PosX'].'00px"});';
				$count++;
			} 
		?>
	});
	
	function runTest(grid, start, end) {
		var graph = new Graph(grid);
		var start = graph.nodes[start[0]][start[1]];
		var end = graph.nodes[end[0]][end[1]];
		var sTime = new Date();
		var result = astar.search(graph.nodes, start, end);
		var eTime = new Date();
		var text = "\n<pre>" + graph.toString() + "\n"+ result.length +" Steps (" + (eTime - sTime) + "ms) " + result.join(", ") + "\n</pre>";
		var nbStep = result.length;
		return {
			result: result,
			time: (eTime - sTime),
			text: text,
			nbStep: nbStep
		};
	}
	
	function showRange(){
		$(".rangeAtt").hide();
		$("#battleGrid td span").hide();
		
		var battleGrid = [
			<?php	
				$count=1;
				echo '[';
				while($row = mysql_fetch_array($resultGrid)){
					echo $row['Status'];
					if( $count % 7 != false){ echo ',';}
					if( ($count % 7 == false) && (mysql_num_rows($resultGrid) != $count)){ echo '],[';}
					if( mysql_num_rows($resultGrid) == $count ){ echo ']';}
					$count++;
				}
			?>
		];
		
		//var result3 = runTest(battleGrid, [0,3], [1,1]);
		//$("#test").append(result3.text);
		
		if(playerMove == 1){
		<?php
			while($row = mysql_fetch_array($resultGridRange)){
				//echo 'rangeDist=Math.abs(('.$row['PosX'].'-playerX))+Math.abs(('.$row['PosY'].'-playerY));';
				
				echo 'var rangeDist'.$row['BATTLEGRID_ID'].' = runTest(battleGrid, [playerY,playerX], ['.$row['PosY'].','.$row['PosX'].']);';
				echo '$("#cell'.$row['PosY'].'-'.$row['PosX'].' a").html(rangeDist'.$row['BATTLEGRID_ID'].'.nbStep);';
				
				echo 'if( (rangeDist'.$row['BATTLEGRID_ID'].'.nbStep <= '.$rowChar['MoveLeft'].') && (rangeDist'.$row['BATTLEGRID_ID'].'.nbStep != 0) ){
					$("#range"+'.$row['BATTLEGRID_ID'].').toggle();
				}';
			}
		?>
		}
	}
	
	function showDist(posX,posY,cellID){
		$(".range").hide();
		playerMove=0;
		
		var battleGrid = [
			<?php	
				$count=1;
				echo '[';
				while($row = mysql_fetch_array($resultGridMove)){
					echo $row['Status'];
					if( $count % 7 != false){ echo ',';}
					if( ($count % 7 == false) && (mysql_num_rows($resultGridMove) != $count)){ echo '],[';}
					if( mysql_num_rows($resultGridMove) == $count ){ echo ']';}
					$count++;
				}
			?>
		];
		
		var resultDist = runTest(battleGrid, [playerY,playerX], [posY,posX]);
		var delayPopup = resultDist.result.length * 500;
		
		$('#test').delay(delayPopup).queue(function() {
		   $(this).append(" done "+delayPopup)
		   $('#popConfirmMove').show();
		});
		
		$('#setMoveID').val(cellID);
		$('#setDelay').val(<?php echo $rowChar['TurnDelay']; ?>+(resultDist.result.length*10));
		
		for ($i=0; $i<=resultDist.result.length; $i++){
			
			// recover grid position
			if(resultDist.result[$i] != 'undefined'){
				moveToY=resultDist.result[$i].toString().substring(1,2)
				moveToX=resultDist.result[$i].toString().substring(3,4)
			}
			
			//set variables
			if($i == 0){
				rangeDist=Math.abs((moveToX-playerX))+Math.abs((moveToY-playerY));
			
				moveX=moveToX-playerX;
				moveY=moveToY-playerY;
			}else{
				rangeDist=Math.abs((moveToX-resultDist.result[($i-1)].toString().substring(3,4)))+Math.abs((moveToY-resultDist.result[($i-1)].toString().substring(1,2)));
			
				moveX=moveToX-resultDist.result[($i-1)].toString().substring(3,4);
				moveY=moveToY-resultDist.result[($i-1)].toString().substring(1,2);
			}
			
			//$("#test").append("X: "+moveX+" Y: "+moveY+" Dist: "+resultDist.result.length+"<br/>Start: "+ playerY +"-"+ playerX + " Dest: "+ moveToY +"-"+ moveToX+"<br/>");
			
			if(moveX != 0){
				$("#player1").animate({ left: "+="+moveX+"00px",}, 500);
			}
			
			if(moveY != 0){
				$("#player1").animate({ top: "+="+moveY+"00px",}, 500);
			}
		}
		
	}
	
	function cancelMove(){
		$("#player1").css({"top":"<?php echo $rowChar['PosY']; ?>00px","left":"<?php echo $rowChar['PosX']; ?>00px"});
		$('#popConfirmMove').hide();
		$('#test').stop(true);
		playerMove=1;
	}
	
	function confirmMove(){
		$("#formUpdateMove").submit();
	}
	
	function showAttRange(){
		$(".range").hide();
		$("#battleGrid td span").hide();
		
		var battleGrid = [
			<?php	
				$count=1;
				echo '[';
				while($row = mysql_fetch_array($resultGridAtt)){
					echo $row['Status'];
					if( $count % 7 != false){ echo ',';}
					if( ($count % 7 == false) && (mysql_num_rows($resultGridAtt) != $count)){ echo '],[';}
					if( mysql_num_rows($resultGridAtt) == $count ){ echo ']';}
					$count++;
				}
			?>
		];
		
		if(playerMove == 1){
		<?php
			while($row = mysql_fetch_array($resultGridRangeAtt)){
				
				echo 'var rangeDist'.$row['BATTLEGRID_ID'].' = runTest(battleGrid, [playerY,playerX], ['.$row['PosY'].','.$row['PosX'].']);';
				echo '$("#cell'.$row['PosY'].'-'.$row['PosX'].' a").html("");';
				
				echo 'if( (rangeDist'.$row['BATTLEGRID_ID'].'.nbStep <= '.$rowChar['AttackRange'].') && (rangeDist'.$row['BATTLEGRID_ID'].'.nbStep != 0) ){
					$("#rangeAtt"+'.$row['BATTLEGRID_ID'].').toggle();
				}';
			}
		?>
		}
	}
	
	function showTargetStat(charID,posY,cellID){
		
		$charName="Soldier";
		$charHP="30";
		$charHPmax="50";
		
		$("#test").append("Attack: "+$charName+charID+" HP: "+$charHP+" / "+$charHPmax+"<br/>");
		$("#playerStat"+charID).show();
		
	}
	
	function showAttackStat(charID,posY,cellID){
		
		$charName="Soldier";
		$charHP="30";
		$charHPmax="50";
		
		$("#test").append("Attack: "+$charName+charID+" HP: "+$charHP+" / "+$charHPmax+"<br/>");
		$("#playerStat"+charID).show();
		
	}
	
	function endTurn(){
		$('#setEndTurn').val(1);
		$('#setDelay').val(<?php echo $rowChar['TurnDelay']; ?>+100);
		$("#formUpdateMove").submit();
	}
	

</script>

<p>Burarria - Battle</p>

<div id="grid">

<?php
	$count=1;
	while($row = mysql_fetch_array($resultCharPos2)){
		if($row['Turn'] == 1){ $showFunction='onClick="showRange();"'; }else{ $showFunction='onClick="showTargetStat('.$row['BATTLECHAR_ID'].',2,3);"'; }
		echo '<a href="javascript:;" '.$showFunction.' id="player'.$row['BATTLECHAR_ID'].'" class="player"></a>';
		$count++;
	}
?>

<table id="battleGrid" border="0" cellspacing="0" cellpadding="0">

	<?php
		$count=50;
		for ($i=0; $i<=6; $i++){
			echo '<tr id="row'.$i.'">';
			
			for ($j=0; $j<=6; $j++){
			
 				/*$queryAddGrid = "INSERT INTO battlegrid (`BATTLEMAP_ID`, `Name`, `TERRAIN_ID`, `posX`, `posY`, `Status`) 
					 VALUES ('1', '".$i."-".$j."', '1', '".$j."', '".$i."', '1');";
				$resultAddGrid = mysql_query($queryAddGrid); */
			
				echo '<td id="cell'.$i.'-'.$j.'">
					 <a href="javascript:;" id="range'.$count.'" onclick="showDist('.$j.','.$i.','.$count.')" class="range">'.$i.'-'.$j.'</a>
					 <a href="javascript:;" id="rangeAtt'.$count.'" onclick="showAttackStat('.$j.','.$i.','.$count.')" class="rangeAtt">'.$i.'-'.$j.'</a>
					 <span>-</span></td>';
				$count++;
			}
			echo '</tr>';
		}
	
		//<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
	?>
	
</table>

</div>

<?php
	$count=1; 
	while($row = mysql_fetch_array($resultCharInfo)){
		if($row['Turn'] == 1){ $showClass=' activePlayer'; }else{ $showClass=''; }
		echo '<div id="playerStat'.$row['BATTLECHAR_ID'].'" class="playerStat'.$showClass.'">Character: '.$row['BATTLECHAR_ID'].'<br/>HP: '.$row['CurrentHP'].' / '.$row['MaxHP'].'</div>';
		$count++;
	}
?>

<form name="formUpdateMove" id="formUpdateMove" method="post" action="">
	<input type="hidden" name="setCharID" id="setCharID" value="0">
	<input type="hidden" name="setDelay" id="setDelay" value="0">
	<input type="hidden" name="setMoveID" id="setMoveID" value="0">
	<input type="hidden" name="setEndTurn" id="setEndTurn" value="0">
	<input type="hidden" name="setUpdateMove" id="setUpdateMove" value="setUpdateMove">
</form>

<div id="test">
<?php
	while($row = mysql_fetch_array($resultCharTest)){
		echo 'Char: '.$row['BATTLECHAR_ID'].' - '.$row['BATTLEGRID_ID'].'('.$row['PosX'].','.$row['PosY'].') - '.$row['MoveLeft'].' - Turn: '.$row['Turn'].'<br/>';
	}
?>
</div>

<div id="popAction">
	<a href="javascript:;" onClick="showRange();" id="btMove">Move</a>
	<a href="javascript:;" onClick="showAttRange();" id="btAttack">Attack</a>
	<a href="javascript:;" onClick="endTurn();" id="btEndTurn">End Turn</a>
</div>

<div id="popConfirmMove">
	<div>MOVE</div>
	<a href="javascript:;" onClick="confirmMove();" class="btConfirm">Confirm</a>
	<a href="javascript:;" onClick="cancelMove();" class="btCancel">Cancel</a>
</div>



</body>
</html> 
