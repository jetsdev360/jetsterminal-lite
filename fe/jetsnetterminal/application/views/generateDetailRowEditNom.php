<tr>
	<td style='width:20%' class='bg'> <b> CCY </b> </td>
	<td>

		<!-- <input name='ccy[]' id='ccy<?= $no ?>' type='text' value=''> -->
		<select name='ccy[]' id='ccy<?= $no ?>' type='text' value='' onchange="onccy(<?= $no ?>)">
			<option value="IDR">IDR</option>
			<option value="USD">USD</option>
		</select>

	</td>
	<td class='bg'> <b> TIPE </b> </td>
	<td>

		<select name='type[]' id='type<?= $no ?>' type='text' value='' onchange="ontype(<?= $no ?>)">
		<option value="Notes">Notes</option>
		<option value="Coin">Coin</option>
		</select>
	</td>
	<td style='width:20%' class='bg'> <b> DENOMINASI </b> </td>
	<td>
		<select name='denom[]' id='denom<?= $no ?>'  onchange="ontype(<?=$no?>)" type='text' value=''>
			<option value="100.000">100.000</option>
			<option value="75.000">75.000</option>
			<option value="50.000">50.000</option>
			<option value="20.000">20.000</option>
			<option value="10.000">10.000</option>
			<option value="5.000">5.000</option>
			<option value="2.000">2.000</option>
			<option value="1.000">1.000</option>
			<option value="500">500</option>
			<option value="200">200</option>
			<option value="100">100</option>
			<option value="50">50</option>
		</select>

	</td>
	<td style='width:20%' class='bg'> <b>EMISI </b> </td>
	<td>

		<select name='emisi[]' id='emisi<?= $no ?>' type='text' value='' onchange="calculatenom(<?= $no ?>)">
			<option value="1999">1999</option>
			<option value="2005">2005</option>
			<option value="2009">2009</option>
			<option value="2011">2011</option>
			<option value="2014">2014</option>
			<option value="2016">2016</option>
			<option value="2020">2020</option>
			<option value="2022">2022</option>
		</select>

	</td>
	<td style='width:20%' class='bg'> <b>KUALITAS </b> </td>
	<td>

		<select name='kualitas[]' id='kualitas<?= $no ?>' type='text' value='' onchange="calculatenom2(<?= $no ?>)">
			<option value="Good">Good</option>
			<option value="Medium">Medium</option>
			<option value="Bad">Bad</option>
			<option value="Unsorted">Unsorted</option>
		</select>

	</td>
	<td class='bg' id="lembar-text<?= $no ?>"> <b> LEMBAR </b> </td>
	<td>

		<input name='lembar[]' id='lembar<?= $no ?>' type='text' value='' onchange="onlembar(<?= $no ?>)">

	</td>
	<td style='width:20%' class='bg'> <b> NOMINAL: </b> </td>
	<td>

		<input name='nominals[]' id='nominal<?= $no ?>' type='text' value=''>

	</td>
	<td>
		<a class='btn btn-block btn-danger btn-sm' href="javascript:deleteItem(<?= $no ?>)" id="delete<?=$no?>">
			<i class='fa fa-trash'></i>
		</a>
	</td>
</tr>
