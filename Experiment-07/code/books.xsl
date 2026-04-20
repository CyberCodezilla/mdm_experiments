<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet xmlns:xsl="http://www.w3.org/1999/XSL/Transform" version="1.0">
<xsl:output method="html" indent="yes"/>
<xsl:template match="/">
<html>
<head>
<title>Library Catalog</title>
<style>
body {
  font-family: Arial, Helvetica, sans-serif;
  background: linear-gradient(to right, #eef2f3, #ffffff);
  margin: 0;
  padding: 0;
}
.container {
  width: 80%;
  margin: 40px auto;
  background: #ffffff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
h1 {
  text-align: center;
  color: #2c3e50;
  margin-bottom: 20px;
  border-bottom: 2px solid #3498db;
  padding-bottom: 10px;
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}
th {
  background-color: #2c3e50;
  color: #ffffff;
  padding: 12px;
  text-transform: uppercase;
  font-size: 14px;
}
td {
  padding: 10px;
  text-align: center;
  border-bottom: 1px solid #dddddd;
}
tr:nth-child(even) {
  background-color: #f9f9f9;
}
tr:hover {
  background-color: #f1f7ff;
}
.price {
  font-weight: bold;
  color: #27ae60;
}
.highlight {
  color: #c0392b;
  font-weight: bold;
}
.footer {
  text-align: center;
  margin-top: 15px;
  font-size: 13px;
  color: #7f8c8d;
}
</style>
</head>
<body>
<div class="container">
<h1>Library Book Catalog</h1>
<table>
<tr>
  <th>Sr. No</th>
  <th>Title</th>
  <th>Author</th>
  <th>Price (INR)</th>
</tr>
<xsl:for-each select="library/book">
<tr>
  <td><xsl:number count="book"/></td>
  <td><xsl:value-of select="title"/></td>
  <td><xsl:value-of select="author"/></td>
  <td>
    <span class="price">
      <xsl:value-of select="price"/>
    </span>
    <xsl:if test="price &gt; 400">
      <span class="highlight"> (High)</span>
    </xsl:if>
  </td>
</tr>
</xsl:for-each>
</table>
<div class="footer">
  Total Books: <xsl:value-of select="count(library/book)"/>
</div>
</div>
</body>
</html>
</xsl:template>
</xsl:stylesheet>
