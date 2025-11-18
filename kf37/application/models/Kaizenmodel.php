<?php
class Kaizenmodel extends CI_Model
{
  public function __construct()
  {
    $this->load->database();
  }

  public function get_list_position()
  {
    return $this->db->query("
      SELECT * FROM position ORDER BY id
    ")->result_array();
  }

  public function get_list_group_circle($id)
  {
    return $this->db->query("
      SELECT circle_group FROM circle 
      WHERE company_id = '$id'
      GROUP BY circle_group ORDER BY circle_group
    ")->result_array();
  }

  public function fetch_circle_company_data($group, $company)
  {
    return $this->db->query("
      SELECT * FROM circle WHERE circle_group = '$group' AND company_id = '$company'    
    ")->result_array();
  }

  public function get_information_company($param)
  {
    return $this->db->query("
      SELECT * FROM company WHERE id = '$param'
    ")->row();
  }

  public function get_stream_info($param)
  {
    return $this->db->query("
      SELECT * FROM circle WHERE id = '$param'
    ")->row();
  }

  public function check_available_ticket($param)
  {
    return $this->db->query("
      SELECT * FROM guests WHERE ticket_code = '$param'
    ");
  }

  public function get_list_participant($param)
  {
    return $this->db->query("
      SELECT a.*, b.circle_name, c.stream_name, b.seq FROM guests a
      LEFT JOIN circle b ON b.id = a.circle_id
      left join stream c on b.stream_code = c.stream_code
      WHERE a.company_id = '$param' 
      ORDER BY att0 DESC  
    ")->result_array();
  }

  public function dashboard_information($param)
  {
    return $this->db->query("
      SELECT 
      xx.*,
      (xx.qouta - xx.registered) available_ticket,
      ROUND((xx.registered/xx.qouta)*100,0) percent_registed
      FROM
      (
        SELECT 
        a.id, a.code_initial, a.company_name, a.company_limit qouta,
        (SELECT IFNULL(COUNT(1),0) FROM guests WHERE company_id = a.id) registered
        FROM company a
      ) xx
      WHERE xx.id = '$param'
    ")->row();
  }

  public function check_vvip($param)
  {
    return $this->db->query("
      SELECT * FROM guests WHERE ticket_code = '$param' AND position = 'Peserta Circle'
    ")->row();
  }

  public function detail_participant($param)
  {
    return $this->db->query("
      SELECT a.*, b.circle_name , c.stream_name
      FROM guests a
      LEFT JOIN circle b ON b.id = a.circle_id
      LEFT JOIN stream c ON c.stream_code = a.stream_code
      WHERE a.id = '$param'
      ORDER BY att0 DESC  
    ")->row();
  }

  public function get_percent_regis_company()
  {
    return $this->db->query("
      SELECT 
      xx.*,
      (xx.qouta - xx.registered) available_ticket,
      ROUND((xx.registered/xx.qouta)*100,0) percent_registed
      FROM
      (
        SELECT 
        a.id, a.code_initial, a.company_name, a.company_limit qouta,
        (SELECT IFNULL(COUNT(1),0) FROM guests WHERE company_id = a.id) registered
        FROM company a
      ) xx
      ORDER BY percent_registed DESC
    ")->result_array();
  }

  public function get_ticket_information($param)
  {
    return $this->db->query("
      SELECT a.*, TIME(a.att0) jam, b.circle_name , c.stream_name, b.seq
      FROM guests a
      LEFT JOIN circle b ON b.id = a.circle_id
      LEFT JOIN stream c ON c.stream_code = a.stream_code
      WHERE (ticket_encypt = '$param' or ticket_code = '$param')
      ORDER BY att0 DESC  
		")->row();
  }

  public function fetch_participant_company($param)
  {
    return $this->db->query("
      SELECT a.*, ifnull(b.circle_name,'-') as circle_name , c.stream_name
      FROM guests a
      LEFT JOIN circle b ON b.id = a.circle_id
      LEFT JOIN stream c ON c.stream_code = a.stream_code
      WHERE a.company_id = '$param'
      ORDER BY att0 DESC  
    ")->result_array();
  }

  public function get_data_regis_vs_present_1($param)
  {

    if ($param != '') {
      return $this->db->query("
        SELECT
        zz.*
        FROM
        (
          SELECT
          yy.*,
          CASE
            WHEN yy.is_present <> 0 
            THEN 
              CASE 
                WHEN yy.is_present = yy.is_lunch THEN 'F' 
                ELSE 'T'
              END
            ELSE 'F' 
          END status_flag,
          CASE
            WHEN yy.is_present <> 0 
            THEN 
              CASE 
                WHEN yy.is_present = yy.is_lunch THEN 'Makanan Sudah di ambil' 
                ELSE 'Makanan Belum di ambil'
              END
            ELSE 'Tidak Hadir' 
          END status_desc
          FROM
          (
            SELECT 
            xx.company_id, xx.company_name, xx.position, xx.circle_id, xx.circle_name, xx.stream_code,
            SUM(xx.is_regis) is_regis,
            SUM(xx.is_present) is_present,
            SUM(xx.is_lunch) is_lunch
            FROM
            (
              SELECT 
              a.company_id, a.company_name, a.position, a.circle_id, b.circle_name, b.stream_code,
              CASE WHEN a.att0 IS NOT NULL THEN 1 ELSE 0 END is_regis, 
              CASE WHEN a.att1 IS NOT NULL THEN 1 ELSE 0 END  is_present, 
              CASE WHEN a.att2 IS NOT NULL THEN 1 ELSE 0 END is_lunch
              FROM guests a 
              LEFT JOIN circle b ON b.id = a.circle_id
              WHERE a.position = 'Peserta Circle' AND a.circle_id <> 0
              -- AND a.company_id = 49
            ) xx
            GROUP BY xx.company_id, xx.position, xx.circle_id
          ) yy
        ) zz
        WHERE zz.status_flag = 'T' AND zz.stream_code = '$param'
      ")->result_array();
    } else {
      return $this->db->query("
        SELECT
        zz.*
        FROM
        (
          SELECT
          yy.*,
          CASE
            WHEN yy.is_present <> 0 
            THEN 
              CASE 
                WHEN yy.is_present = yy.is_lunch THEN 'F' 
                ELSE 'T'
              END
            ELSE 'F' 
          END status_flag,
          CASE
            WHEN yy.is_present <> 0 
            THEN 
              CASE 
                WHEN yy.is_present = yy.is_lunch THEN 'Makanan Sudah di ambil' 
                ELSE 'Makanan Belum di ambil'
              END
            ELSE 'Tidak Hadir' 
          END status_desc
          FROM
          (
            SELECT 
            xx.company_id, xx.company_name, xx.position, xx.circle_id, xx.circle_name, xx.stream_code,
            SUM(xx.is_regis) is_regis,
            SUM(xx.is_present) is_present,
            SUM(xx.is_lunch) is_lunch
            FROM
            (
              SELECT 
              a.company_id, a.company_name, a.position, a.circle_id, b.circle_name, b.stream_code,
              CASE WHEN a.att0 IS NOT NULL THEN 1 ELSE 0 END is_regis, 
              CASE WHEN a.att1 IS NOT NULL THEN 1 ELSE 0 END  is_present, 
              CASE WHEN a.att2 IS NOT NULL THEN 1 ELSE 0 END is_lunch
              FROM guests a 
              LEFT JOIN circle b ON b.id = a.circle_id
              WHERE a.position = 'Peserta Circle' AND a.circle_id <> 0
              -- AND a.company_id = 49
            ) xx
            GROUP BY xx.company_id, xx.position, xx.circle_id
          ) yy
        ) zz
        WHERE zz.status_flag = 'T'
      ")->result_array();
    }
  }



  public function get_data_regis_vs_present_2()
  {
    return $this->db->query("
      SELECT
      zz.*
      FROM
      (
        SELECT
        yy.*,
        CASE
          WHEN yy.is_present <> 0 
          THEN 
            CASE 
              WHEN yy.is_present = yy.is_lunch THEN 'F' 
              ELSE 'T'
            END
          ELSE 'F' 
        END status_flag,
        CASE
          WHEN yy.is_present <> 0 
          THEN 
            CASE 
              WHEN yy.is_present = yy.is_lunch THEN 'Makanan Sudah di ambil' 
              ELSE 'Makanan Belum di ambil'
            END
          ELSE 'Tidak Hadir' 
        END status_desc
        FROM
        (
          SELECT 
          xx.company_id, xx.company_name, xx.position, 
          sum(xx.ob) ob, 
          sum(xx.tm) tm,
          SUM(xx.is_regis) is_regis,
          SUM(xx.is_present) is_present,
          SUM(xx.is_lunch) is_lunch
          FROM
          (
            SELECT 
            a.company_id, a.company_name, a.position,
            CASE WHEN a.position = 'Observer' THEN 1 ELSE 0 END ob,
            CASE WHEN a.position = 'Top Managemnet' THEN 1 ELSE 0 END tm,
            CASE WHEN a.att0 IS NOT NULL THEN 1 ELSE 0 END is_regis, 
            CASE WHEN a.att1 IS NOT NULL THEN 1 ELSE 0 END  is_present, 
            CASE WHEN a.att2 IS NOT NULL THEN 1 ELSE 0 END is_lunch
            FROM guests a 
            WHERE a.position NOT IN ('Peserta Circle') AND a.position != ''
            -- AND a.company_id = 49
          ) xx
          GROUP BY xx.company_id
        ) yy
      ) zz
      WHERE zz.status_flag = 'T' 
    ")->result_array();
  }


  public function get_data_regis_vs_riwayat($param = null)
  {

    if ($param != null) {
      return $this->db->query("
        SELECT 
        xx.company_id, xx.company_name, xx.position, xx.circle_id, xx.circle_name, xx.stream_code,
        SUM(xx.is_regis) is_regis,
        SUM(xx.is_present) is_present,
        SUM(xx.is_lunch) is_lunch,
        (SELECT guest_name FROM guests WHERE ticket_code = xx.att3) pic
        FROM
        (
          SELECT 
          a.company_id, a.company_name, a.position, a.circle_id, b.circle_name, b.stream_code,
          CASE WHEN a.att0 IS NOT NULL THEN 1 ELSE 0 END is_regis, 
          CASE WHEN a.att1 IS NOT NULL THEN 1 ELSE 0 END  is_present, 
          CASE WHEN a.att2 IS NOT NULL THEN 1 ELSE 0 END is_lunch,
          att3
          FROM guests a 
          LEFT JOIN circle b ON b.id = a.circle_id
          WHERE a.position = 'Peserta Circle' AND a.circle_id <> 0 AND att3 IS NOT NULL AND b.stream_code = '$param'
        ) xx
        GROUP BY xx.company_id, xx.position, xx.circle_id, xx.att3
      ")->result_array();
    } else {
      return $this->db->query("
        SELECT 
        xx.company_id, xx.company_name, xx.position, xx.circle_id, xx.circle_name, xx.stream_code,
        SUM(xx.is_regis) is_regis,
        SUM(xx.is_present) is_present,
        SUM(xx.is_lunch) is_lunch,
        (SELECT guest_name FROM guests WHERE ticket_code = xx.att3) pic
        FROM
        (
          SELECT 
          a.company_id, a.company_name, a.position, a.circle_id, b.circle_name, b.stream_code,
          CASE WHEN a.att0 IS NOT NULL THEN 1 ELSE 0 END is_regis, 
          CASE WHEN a.att1 IS NOT NULL THEN 1 ELSE 0 END  is_present, 
          CASE WHEN a.att2 IS NOT NULL THEN 1 ELSE 0 END is_lunch,
          att3
          FROM guests a 
          LEFT JOIN circle b ON b.id = a.circle_id
          WHERE a.position NOT IN ('Peserta Circle') AND a.position != '' AND att3 IS NOT NULL
        ) xx
        GROUP BY xx.company_id, xx.att3
      ")->result_array();
    }
  }


  public function get_detail_present_for_lunch($key)
  {
    return $this->db->query("
      SELECT * FROM guests WHERE circle_id = '$key' 
      -- AND att1 IS NOT null    
    ")->result_array();
  }

  public function get_detail_present_for_lunch_supporting($key)
  {
    return $this->db->query("
    SELECT * FROM guests a WHERE a.company_id = '$key' AND a.position NOT IN ('Peserta Circle') AND a.position != '' 
    -- AND att1 IS NOT NULL
    ")->result_array();
  }

  public function get_list_stream()
  {
    return $this->db->query("
      SELECT * FROM stream ORDER BY id    
    ")->result_array();
  }

  public function get_lucky_day()
  {
    return $this->db->query("
      SELECT 
      xx.*
      -- position,
      -- COUNT(1) total,
      -- COUNT(1)/150*100 persent
      FROM
      (
        SELECT
        aa.*
        FROM
        (
          SELECT 
          a.ticket_code, a.guest_name, a.company_name, a.position
          FROM guests a WHERE 
          a.position IN ('Peserta Circle','Observer','Top Management') AND a.att1 IS NOT NULL 
          LIMIT 100
        ) aa
        UNION ALL
        SELECT
        bb.*
        FROM
        (
          SELECT 
          a.ticket_code, a.guest_name, a.company_name, a.position
          FROM guests a WHERE 
          a.position IN ('Panitia','Juri','Komite') AND a.status = 3 AND a.att1 IS NOT NULL 
        ) bb
      ) xx
      WHERE ticket_code not in (SELECT ticket_code FROM winner)
      -- GROUP BY position
      ORDER BY RAND()  
    ")->result_array();
  }

  public function manual_checkin($id)
  {
    $this->db->query("
        UPDATE guests SET att1 = now() and status = 2
        WHERE ticket_code  = '$id'
    ");
  }
}
