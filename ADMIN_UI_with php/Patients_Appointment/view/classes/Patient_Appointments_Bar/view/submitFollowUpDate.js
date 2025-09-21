function submitFollowUpDate(inputId, appointmentId, userId, existingPatient, clinic, reason, sex, cellphoneNumber, emailAddress, doctor_id, responseId) {
                const date = document.getElementById(inputId).value;

                if (!date || !appointmentId) {
                    alert("Missing date or appointment ID.");
                    return;
                }

                const params = new URLSearchParams({
                    followupDate: date,
                    appointmentId: appointmentId,
                    userId: userId,
                    existingPatient: existingPatient,
                    clinic: clinic,
                    reason: reason,
                    sex: sex,
                    cellphoneNumber: cellphoneNumber,
                    emailAddress: emailAddress,
                    doctor_id: doctor_id
                });

                params.append("action", "followup");

                fetch('classes/Patient_Appointments_Bar/controller/patients_appointment_bar_controller.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: params.toString()
                })
                .then(response => response.text())
                .then(data => {
                    document.getElementById(responseId).innerText = data;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById(responseId).innerText = "An error occurred.";
                });
            }