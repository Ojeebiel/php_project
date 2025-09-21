function submitPrescription(inputId, appointmentId) {
                const diagnosis = document.getElementById(diagnosisId).value;
                const medicine = document.getElementById(medicineId).value;
                const quantity = document.getElementById(quantityId).value;
                const frequency = document.getElementById(frequencyId).value;
                const validity = document.getElementById(validityId).value;
                const doctor = document.getElementById(doctorId).value;
                const clinic = document.getElementById(clinicId).value;
                const userId = document.getElementById(userIdId).value;
                const appointment_id = document.getElementById(appointment_id).value;
                const note = document.getElementById(noteId).value;



                if (!diagnosis || !medicine || !quantity || !frequency || !validity || !doctor || !clinic || !userId || !appointment_id || !note) {
                    alert("Missing diagnosis or appointment ID.");
                    return;
                }

                const params = new URLSearchParams({
                    diagnosis,
                    medicine_name: medicine,
                    quantity,
                    frequency,
                    validity,
                    doctor,
                    clinic,
                    userId,
                    appointment_id,
                    note,
                    action: 'prescribe'
                });


                fetch('classes/Patient_Appointments_Bar/prescription_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: params.toString()
                })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("An error occurred.");
                });
            }