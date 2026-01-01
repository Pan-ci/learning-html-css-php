<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>8.1. $_POST [variable]</title>
</head>
<body>
    <form method="POST" action="postGetRequestAction.php">
        <table width="400" align="center" cellpadding="2" cellspacing="2">
            <tr>
                <td width="130">
                    Pilih salah satu: Login atau Kirim
                </td>
            </tr>
            <tr></tr>
            <tr>
                <td width="130">Nama kau siapa</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td width="130">Email kau apa</td>
                <td><input type="text" name="email"></td>
            </tr>
            <tr>
                <td><input type="submit" name="btnLogin" value="Login"></td>
                <td><input type="reset" name="reset" value="Reset"></td>
            </tr>
        </table>
    </form>
    <br><br>
    <form method="GET" action="postGetRequestAction.php">
        <table width="400" align="center" cellpadding="2" cellspacing="2">
            <tr>
                <td width="130">Nama kau siapa tadi?</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td width="130">Email kau apa</td>
                <td><input type="text" name="email"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                <input type="submit" name="btnLogin1" value="Kirim">
                <input type="reset" name="reset1" value="Hapus"></td>
            </tr>
        </table>
    </form>
</body>
</html>