function loadPatientInfo(userId, appointment_id) {
                        const xhr = new XMLHttpRequest();
                        xhr.open("POST", "classes/Patient_Information/view/patient_information.php", true);
                        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                        xhr.onload = function () {
                            if (this.status === 200) {
                                document.getElementById("patient-info-container").innerHTML = this.responseText;
                            } else {
                                alert("Failed to load patient information.");
                            }
                        };

                        xhr.send("user_id=" + encodeURIComponent(userId) + "&appointment_id=" + encodeURIComponent(appointment_id));
                    }