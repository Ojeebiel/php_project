                                function sendAction(id, action) {
                                    const formData = new FormData();
                                    formData.append('id', id);
                                    formData.append('action', action);

                                    fetch('classes/Patient_Appointments_Bar/controller/patients_appointment_bar_controller.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(res => res.text())
                                    .then(msg => {
                                        alert(msg);          // Show response
                                        location.reload();   // Reload page after action
                                    });
                                }
