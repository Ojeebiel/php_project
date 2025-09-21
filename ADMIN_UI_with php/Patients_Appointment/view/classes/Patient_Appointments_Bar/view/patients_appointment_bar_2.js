                    function loadPatientInfo(userId) {
                        const xhr = new XMLHttpRequest();
                        xhr.open("POST", "classes/Patient_Information/patient_information.php", true);
                        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                        xhr.onload = function () {
                            if (this.status === 200) {
                                document.getElementById("patient-info-container").innerHTML = this.responseText;
                            } else {
                                alert("Failed to load patient informationssss.");
                            }
                        };

                        xhr.send("user_id=" + encodeURIComponent(userId));
                    }
     