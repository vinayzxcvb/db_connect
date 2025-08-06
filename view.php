<!DOCTYPE html>

<html>
    <body>
        <h2>Registered Users</h2>
        <table border="1">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
            </tr>
            <?php 
            include "db_name.php";

            $sql = "SELECT name, email, age FROM user_details";
            $result = $conn->query($sql);

            if($result->num_rows>0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                            <td>".$row["name"]."</td>
                            <td>".$row["email"]."</td>
                            <td>".$row["age"]."</td>
                          </tr>";
                }
            }
                else{
                    echo "<tr><td colspan='3'>No records found</td></tr>";
                }
            $conn->close();
            ?>
        </table>  
    </body>
</html>