<?php
// employees.php: receives employee data from form, runs mymain2, outputs result

if (
    isset($_POST['emp1Name']) && isset($_POST['emp1Age']) &&
    isset($_POST['emp1Years']) && isset($_POST['emp1Salary']) &&
    isset($_POST['emp2Name']) && isset($_POST['emp2Age']) &&
    isset($_POST['emp2Years']) && isset($_POST['emp2Salary'])
) {
    $args = [
        escapeshellarg($_POST['emp1Name']),
        escapeshellarg($_POST['emp1Age']),
        escapeshellarg($_POST['emp1Years']),
        escapeshellarg($_POST['emp1Salary']),
        escapeshellarg($_POST['emp2Name']),
        escapeshellarg($_POST['emp2Age']),
        escapeshellarg($_POST['emp2Years']),
        escapeshellarg($_POST['emp2Salary'])
    ];

    $cmd = "/var/www/html/mymain2 " . implode(" ", $args);
    $output = shell_exec($cmd . " 2>&1");

    // Output HTML
    echo "<html><body>";
    echo "<h2>Employee Output</h2>";
    echo "<pre>$output</pre>";
    echo "<a href='index.php'>Go back</a>";
    echo "</body></html>";
} else {
    echo "<html><body>";
    echo "<p>Missing employee data!</p>";
    echo "<a href='index.php'>Go back</a>";
    echo "</body></html>";
}
?>
