<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve</title>
    <style>
    body {
    width: 100%;
    height: 100vh;
    display: flex;
    flex-direction: column;
    background-color: white;
    padding: auto;
    margin-top: 20px;
    font-family: 'Poppins', sans-serif;
}

.reserve_title {
    text-align: center;
    padding: 20px;
    position: relative;
    top: 60px;
}

.reserve_box {
    display: flex;
    flex-wrap: wrap;
    /* Allow items to wrap to the next line */
    padding: 0px;
}

.reserve_img,
.reserve_content {
    width: 50%;
    /* Each takes up 50% of the width */
    box-sizing: border-box;
}

.reserve_img img {
    width: 100%;
    /* Make the image fill the container */
    height: 750px;
}

.reserve_content {
    text-align: left;
}



form {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    top: 110px;

}

.reserve_content h1 {
    color: #609b65;
    font-family: 'Archivo Black', sans-serif;
    font-size: 72px;
    padding: 20px;


}

.reserve_content h2 {
    color: #609b65;
    font-size: 35px;
    font-family: 'Inter', sans-serif;
    margin: 15px 0;
    position: relative;
    bottom: 40px;
}

.from_row {
    margin: 25px 0;
}


/* Add this CSS to style the input fields */
input[type="text"] {
    flex: 1;
    width: 450px;
    height: 50px;
    padding: 10px;
    border: none;
    border-radius: 30px;
    background-color: #609b65;
    /* White background for input fields */
    color: #ffffff;
}

input[type="text"]::placeholder {
    color: #ffffff;
    /* Adjust the color of the placeholder text */
    width: 80%;
    /* Adjust the width as needed */
    font-size: 25px;
    font-weight: 600;
    margin-left: 10px;
}

/* Add this CSS to style the dividing line */

input[type="submit"] {
    width: 170px;
    padding: 15px;
    margin-top: 38px;
    background-color: #609b65;
    /* Green background for the submit button */
    color: #fff;
    /* White text color for the submit button */
    border: none;
    border-radius: 23px;
    cursor: pointer;
    font-size: 22px;
    font-weight: 700;
}
    </style>
</head>

<body>
    <!------ Reserve playground ------>
    <section id="RESERVE">
        <!-- <div class="reserve_title">

        </div> -->
        <div class="reserve_box">
            <div class="reserve_content">
                <div class="reserve_title">
                    <h1>Join The Club</h1>
                </div>
                <form action="process_reservation.php" method="post">
                    <h2>Reserve Now</h2>
                    <!-- <div class="from_row">

                        <input type="text" id="name" name="name" placeholder="Name">
                    </div> -->
                    <!-- <div class="from_row">

                        <input type="text" id="phone" name="phone" placeholder="Phone">
                    </div> -->
                    <div class="from_row">
                        <label for="day">Select Day:</label>
                        <input type="date" id="selected_date" name="selected_date" required><br>
                    </div>
                    <input type="submit" value="Submit">
                </form>
            </div>
        </div>
    </section>

</body>

</html>