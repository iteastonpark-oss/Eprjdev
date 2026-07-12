<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:42 PM
 */
?>
<?php defined('BASEPATH') or exit('No direct script access allowed');

class Dropdown_Model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	/**
	 * @param $name
	 * @param $id
	 * @param string $atribut
	 * @return string
	 *
	 */

	public function getDropdownGender($name, $id, $atribut = '')
	{
		$options = array(
			'' => '--choose--',
			'laki-laki' => 'laki-laki',
			'perempuan' => 'perempuan',
		);
		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownBulan($name, $id, $atribut = '')
	{
		$options = array(
			'' => '--Pilih Bulan--',
			'01' => 'Januari',
			'02' => 'Februari',
			'03' => 'Maret',
			'04' => 'April',
			'05' => 'Mei',
			'06' => 'Juni',
			'07' => 'Juli',
			'08' => 'Agustus',
			'09' => 'September',
			'10' => 'Oktober',
			'11' => 'November',
			'12' => 'Desember',
		);
		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownHari($name, $id, $atribut = '')
	{
		$options = array();
		for ($i = 0; $i <= 31; $i++) {
			$options[$i] = $i;
		}
		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownNamaHari($name, $id, $atribut = '')
	{
		$options = array(
			'SENIN' => 'SENIN',
			'SELASA' => 'SELASA',
			'RABU' => 'RABU',
			'KAMIS' => 'KAMIS',
			'JUMAT' => 'JUMAT',
			'SABTU' => 'SABTU',
			'MINGGU' => 'MINGGU',
		);

		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownTahun($name, $id, $atribut = '')
	{
		$options = array();
		for ($i = '2010'; $i <= (date('Y') + 2); $i++) {
			$options[$i] = $i;
		}
		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownLevel($name, $id, $atribut = '')
	{
		$options = $this->apl->get_dropdown_list(
			"select id,level as pilih
 from `admin_level` where id <= " . $this->session->level,
			""
		);

		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownAgama($name, $id, $atribut = '')
	{
		$options = array(
			'' => '--choose--',
			'islam' => 'Islam',
			'kristen' => 'Kristen',
			'katolik' => 'Katholik',
			'hindu' => 'Hindu',
			'budha' => 'Budha',
			'konghucu' => 'Konghucu',
			'lainnya' => 'Lainnya',
		);

		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownStatusPerkawinan($name, $id, $atribut = '')
	{
		$options = array(
			'' => '-- Choose --',
			'lajang' => 'Lajang',
			'menikah' => 'menikah',
			'duda' => 'Duda',
			'janda' => 'Janda',
		);

		return form_dropdown($name, $options, $id, $atribut);
	}


	public function getDropdownPendidikan($name, $id, $atribut = '')
	{
		$options = array(
			'' => '-- Choose --',
			'SD' => 'SD / SEDERAJAT',
			'SMP' => 'SMP / SEDERAJAT',
			'SMA' => 'SMA / SEDERAJAT',
			'D1' => 'D1',
			'D2' => 'D2',
			'D3' => 'D3',
			'S1' => 'S1',
			'S2' => 'S2',
			'S3' => 'S3',
		);
		return form_dropdown($name, $options, $id, $atribut);
	}


	public function getHubunganKeluarga($name, $id, $atribut = '')
	{
		$options = array(
			'' => '-- Choose --',
			'Ayah' => 'Ayah',
			'Ibu' => 'Ibu',
			'Istri' => 'Istri',
			'Suami' => 'Suami',
			'Anak' => 'Anak',
		);

		return form_dropdown($name, $options, $id, $atribut);
	}

	/**
	 * @param $name
	 * @param $id
	 * @param string $atribut
	 * @return string
	 *
	 *
	 * DROPDOWN LOKASI
	 */
	public function getDropdownDesa($name, $id, $atribut = '')
	{
		$options = $this->apl->get_dropdown_table("lok_desa", "id_desa", "nama", "-- Choose --");
		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownKec($name, $id, $atribut = '')
	{
		$options = $this->apl->get_dropdown_table("lok_kec", "id_kec", "nama", "-- Choose --");
		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownKota($name, $id, $atribut = '')
	{
		$options = $this->apl->get_dropdown_table("lok_kab", "id_kab", "nama", "-- Choose --");
		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownProv($name, $id, $atribut = '')
	{
		$options = $this->apl->get_dropdown_table("lok_prov", "id_prov", "nama", "-- Choose --");
		return form_dropdown($name, $options, $id, $atribut);
	}

	function getKabupatenByProv($name, $id, $provId = "", $atribut = "")
	{
		$options = $this->apl->get_dropdown_list(
			"select id_kab,nama as pilih
 from `lok_kab` where id_prov='" . $provId . "'",
			"-- Choose --"
		);
		return form_dropdown($name, $options, $id, $atribut);
	}

	function getKecamatanByKota($name, $id, $id_kab = "", $atribut = "")
	{
		$options = $this->apl->get_dropdown_list(
			"select id_kec,nama as pilih
 from `lok_kec` where id_kab='" . $id_kab . "'",
			"-- Choose --"
		);
		return form_dropdown($name, $options, $id, $atribut);
	}

	function getDesaByKec($name, $id, $id_kec = "", $atribut = "")
	{
		$options = $this->apl->get_dropdown_list(
			"select id_desa,nama as pilih
 from `lok_desa` where id_kec='" . $id_kec . "'",
			"-- Choose --"
		);
		return form_dropdown($name, $options, $id, $atribut);
	}

	public function getDropdownKotaNama($name, $id, $atribut = '')
	{
		$options = $this->apl->get_dropdown_list(
			"select nama,nama as pilih
 from `lok_kab`",
			"-- Choose --"
		);
		return form_dropdown($name, $options, $id, $atribut);
	}

	/**
	 *
	 *
	 *
	 *
	 */


	/**
	 * Dropdown Aplikasi
	 */

	public function getDropdownKategori($name, $id, $atribut = '')
	{
		$options = $this->apl->get_dropdown_list(
			"select id_kategori,nama as pilih
 from `kategori` where hapus = 0",
			"..:: Pilih ::.."
		);
		return form_dropdown($name, $options, $id, $atribut);
	}

}

?>
