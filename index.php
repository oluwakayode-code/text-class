<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    </script>
</head>
<body>
<div class="container-fluid col-lg-6 col-10 mx-auto mt-lg-5 mt-3 p-lg-4 p-2 shadow rounded-3">
        <h3 class="text-center text-decoration-underline ">student sign up </h3>
        <p style="display: none;" id="errorMsg"></p>

        <form action="signinprocess.php" method="POST">
        <input type="fullname" class="form-control shadow-none my-lg-3 my-2" placeholder="fullname" name="fullname">
            <input type="text" class="form-control shadow-none my-lg-3 my-2" placeholder="Email" name="email">
            <input type="password" class="form-control shadow-none my-lg-3 my-2" placeholder="Password" name="password">
            <input type="id" class="form-control shadow-none my-lg-3 my-2" placeholder="id" name="id">
            <input type="role" class="form-control shadow-none my-lg-3 my-2" placeholder="role" name="role">

            <input type="submit"  name="submit">
        </form>
</body>
</html>
<?php



?>