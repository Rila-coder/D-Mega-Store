<?php
    $server_name = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "d_mega_store";

    $conn = new mysqli($server_name, $user_name, $password, $db_name);

    $sql = "SELECT * FROM product_details";
    $result = mysqli_query($conn, $sql);
?>


<div class="exculusive-products-items">
    <?php
        if($result && mysqli_num_rows($result)>0){
            while($row = mysqli_fetch_assoc($result)){
                echo '<div class="exculusive-items" data-aos="zoom-in" data-aos-duration="1000">
                        <div class="exculusive-img">
                            <img src="./PHP/upload/'.$row['product_img1'].'"
                                alt="">
                        </div>
                        <div class="exculusive-name">
                            <h3>'.$row['product_name'].'</h3>
                        </div>
                        <div class="exculasive-price">
                            <h4>Rs : <span>'.$row['selling_price'].'</span>.00</h4>
                        </div>
                    </div>';
            }
        }
    ?>
</div>