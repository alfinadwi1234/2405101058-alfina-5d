<HTML>

<HEAD>

<TITLE>Contoh Program Javascript</TITLE>

</HEAD>

<SCRIPT language="Javascript">

function pesan(){

alert ("memanggil javascript lewat body onload")

}

</SCRIPT>

<BODY onload=pesan()>

</BODY>

</HTML>

<HTML>

<HEAD>

<TITLE>Contoh Program Javascript</TITLE>

</HEAD>

<SCRIPT language="Javascript">

function test (vall, val2)

{

document.write("<br>"+"Perkalian: vall*val2 "+"<br>")

document.write(vall*val2)

document.write("<br>"+"Pembagian: val1/val2 "+"<br>")

document.write(val1/val2)

document.write("<br>"+"Penjumlahan: vall+val2 "+"<br>")

document.write(val1+val2)

document.write("<br>"+"Pengurangan: vall-val2 "+"<br>")

document.write(vall-val2)

document.write("<br>"+"Modulus: val1%val2 "+"<br>")

document.write(val1%val2)

}

</SCRIPT>

<BODY>

<input type="button" name="button1" value="arithmetic"

onclick=test(9,4)>

</BODY>

</HTML>