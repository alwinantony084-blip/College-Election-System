<?php include('head.php'); ?> <!-- Include your header file -->

<body style="background-color: #f4f6f9;"> <!-- Light background color for the entire page -->

    <!-- Home Button -->
    <div style="text-align: right; padding: 20px;">
        <a href="main_page.php" class="btn btn-primary" style="font-size: 16px; padding: 10px 20px; background-color: #4CAF50; border: none; border-radius: 5px; text-decoration: none;">
            Home
        </a>
        <a href="login.php" class="btn btn-primary" style="font-size: 16px; padding: 10px 20px; background-color: #4CAF50; border: none; border-radius: 5px; text-decoration: none;">
            Login
        </a>
        
    </div>

    <!-- Page Content -->
    <div class="container mt-5" style="background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);">
        <!-- Add an Image for Visual Appeal -->
        <div class="row">
            <div class="col-lg-12">
                <img src="election.jpg" alt="Election Banner" style="width: 100%; border-radius: 10px; margin-bottom: 30px;">
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <h2 style="color: #4CAF50; font-weight: bold;">College Election Management System</h2>
                <p style="font-size: 18px; line-height: 1.6;">
                    The <strong>College Election Management System</strong> is a digital platform designed to streamline the entire process of organizing and conducting student elections in a college or university. By automating key election components, the system ensures transparency, efficiency, and security from candidate registration to vote counting.
                </p>

                <h3 style="color: #4CAF50; font-weight: bold;">Key Components:</h3>
                <ol style="font-size: 17px; line-height: 1.8;">
                    <li><strong>Student Registration:</strong> Students can register for voting using their credentials. The system validates their eligibility, ensuring that only authorized students participate in the election process.</li>
                    <li><strong>Candidate Management:</strong> The system allows candidates to submit nominations, which are verified by election authorities. Relevant details about each candidate, such as manifestos and qualifications, are made accessible to voters.</li>
                    <li><strong>Election Management:</strong> Administrators can create, schedule, and manage elections. This includes setting deadlines for nominations, campaigning, and voting, all of which are handled in an organized manner through the platform.</li>
                    <li><strong>Voting Process:</strong> The system provides a secure and anonymous platform for students to cast their votes. The process prevents multiple votes from the same individual, ensuring integrity in the voting process.</li>
                    <li><strong>Result Management:</strong> Once voting is complete, the system automatically counts the votes and generates accurate election results. These results are displayed transparently to all stakeholders.</li>
                    <li><strong>Security:</strong> Sensitive data such as student information, votes, and results are protected using encryption and strict access controls, ensuring data privacy and security throughout the election process.</li>
                </ol>

                <h3 style="color: #4CAF50; font-weight: bold;">Benefits:</h3>
                <p style="font-size: 18px; line-height: 1.6;">
                    This system not only saves time and resources but also enhances the credibility and fairness of the election process by eliminating manual errors and potential bias. With automation, colleges can ensure a smooth and transparent election experience.
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include('footer.php'); ?> <!-- Include your footer file -->
</body>
</html>


