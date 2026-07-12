<!-- Ini bagian body modal yang akan diload -->
<table class="table table-bordered">
    <tr>
        <th>Nama Perusahaan</th>

        <td><?= (isset($item['perusahaan'])) ? $item['perusahaan'] : 'Pemenang Lelang Belum ditentukan.'; ?></td>
    </tr>
</table>