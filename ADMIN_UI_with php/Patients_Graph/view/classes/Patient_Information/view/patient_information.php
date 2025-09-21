<?php 

    include __DIR__.'/../model/patient_graph_model.php';
    include __DIR__.'/../controller/patient_graph_controller.php';

?>

            <div class="level_4_sub_container_1_child_section_3" id="patient-info-container"  style="display: flex; flex-wrap: wrap; gap: 12px; max-height: 95%; overflow-y: auto; padding: 10px;">
                <div class="container111" style="background-color: #d9e6d9;">
                    <canvas id="myChart2"></canvas>
                </div>
                <div class="container111" style="background-color: #e6d9d9; width: 350px;">
                    <canvas id="genderChart"></canvas>
                </div>

                <div class="container111" style="background-color: #d9d9e6; width: 350px;">
                    <canvas id="privilegeChart"></canvas>
                </div>
                        
                
            </div>


            <script>
                const addressData = <?php echo json_encode($addressCounts); ?>;
                const labels = addressData.map(item => item.address_barangay);
                const data = addressData.map(item => item.total);

                function generateColors(count) {
                    const backgroundColors = [];
                    const borderColors = [];

                    for (let i = 0; i < count; i++) {
                        const r = Math.floor(Math.random() * 156 + 100); 
                        const g = Math.floor(Math.random() * 156 + 100);
                        const b = Math.floor(Math.random() * 156 + 100);
                        backgroundColors.push(`rgba(${r}, ${g}, ${b}, 0.8)`);
                        borderColors.push(`rgba(${r}, ${g}, ${b}, 1)`);
                    }
                    return { backgroundColors, borderColors };
                }

                const { backgroundColors, borderColors } = generateColors(data.length);

                // Pie chart - Address
                new Chart(document.getElementById('myChart2').getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Total Users by Barangay',
                            data: data,
                            backgroundColor: backgroundColors,
                            borderColor: borderColors,
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'top' },
                            title: { display: true, text: 'User Distribution by Barangay' }
                        }
                    }
                });

                // Doughnut chart - Gender
                const genderData = [<?php echo $maleCount; ?>, <?php echo $femaleCount; ?>];
                new Chart(document.getElementById('genderChart').getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Male', 'Female'],
                        datasets: [{
                            data: genderData,
                            backgroundColor: ['#74c0fc', '#f783ac'],
                            borderColor: ['#4dabf7', '#f06595'],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' },
                            title: { display: true, text: 'User Distribution by Gender' }
                        }
                    }
                });

                // Bar chart - Privileges
                const privilegeData = [<?php echo $adminCount; ?>, <?php echo $userCount; ?>];
                new Chart(document.getElementById('privilegeChart').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: ['Admin', 'User'],
                        datasets: [{
                            label: 'Users',
                            data: privilegeData,
                            backgroundColor: ['#63e6be', '#ffd43b'],
                            borderColor: ['#38d9a9', '#fab005'],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: { y: { beginAtZero: true } },
                        plugins: {
                            title: { display: true, text: 'User Privilege Distribution' },
                            legend: { display: false }
                        }
                    }
                });
            </script>
    <!-- <div class="level_5_sub_container_1_child_section_3_sub_section_1">
    </div> -->
    