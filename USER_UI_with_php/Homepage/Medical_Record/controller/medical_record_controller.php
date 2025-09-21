<?php 

$sql = "SELECT 
        mh.medical_history_id,
        mh.user_id,
        mh.diagnosis,
        mh.doctor,
        mh.clinic,
        mh.validity                  AS history_validity,
        mh.date_created              AS history_created,
        mh.appointmentId             AS mh_appointmentId,

        p.appointmentId              AS p_appointmentId,
        p.medicine_name,
        p.quantity,
        p.frequency,
        p.note,

        fa.schedule                  AS finished_schedule,
        fa.appointment_finished_date AS finished_date
    FROM group7_a_medical_history AS mh

    -- prescriptions
    JOIN group7_a_medical_history_prescription AS p
      ON mh.medical_history_id = p.medical_history_id

    -- finished appointments (may not exist for every history)
    LEFT JOIN group7_a_finished_appointments AS fa
      ON mh.appointmentId = fa.appointment_id
     AND mh.user_id      = fa.user_id

    WHERE mh.user_id = $current_user_id
    ORDER BY mh.date_created DESC;";
    $result = $conn->query($sql);

?>