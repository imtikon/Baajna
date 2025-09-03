<script type="text/javascript">
    /*\n\<td class=" for_hide">' + row.distributor_id + '</td>\n\*/
    $(document).ready(function () {
        /* Script To show Album id wise all song list in modal*/
        $(".album_id_wise_song_list_modal").on('click', function () {
            $("#box-table, #table-modal #modal_table_body").empty();
            var album_id = $(this).attr("data-id");
            if (album_id != "")
            {
                $.ajax({
                    method: "POST",
                    url: "<?php echo site_url('Album/ajax_album_id_wise_all_song') ?>",
                    data: "album_id=" + album_id,
                    dataType: 'json',
                    success: function (data) {
                        if (data.length > 0) {
                            var serial = 0;
                            $.each(data, function (index, row) {
                                serial++;
                                $('#box_table').show();
                                if (serial == 1) {
                                    $('#modal_title').append('<strong class="custom_text_2">' + row.album_name + '</strong>');
                                }

                                $('#modal_table_body').append('<tr class="' + row.id + '">\n\
                            <td>' + serial + '</td>\n\
                            <td><img src="<?php echo base_url() . GET_IMAGE_PATH; ?>' + row.cover_image + '" height="80px" width="80px"></td>\n\
                            \n\<td class=" for_hide" style="text-align:left"><strong>Song : </strong>' + row.name + '<br><strong></strong>' + row.name_bn + '<br><strong class="custom_text_3">Album : </strong>' + row.album_name + '<br><strong class="custom_text_2">Duration : </strong>' + row.duration + '</td>\n\
                            \n\<td>' + row.artist_name + '</td>\n\
                            \n\<td class=" for_hide">' + row.release_date + '</td>\n\
                            <td class=" for_hide">' + row.status + '</td>\n\
                            </tr>');
                            });
                        } else {

                            $('#modal_title').hide();
                            $('#modal_table_body').append('<tr><td colspan="7" text-align="center" class="custom_text_2">No Song Found for this album</td></tr>');
                        }
                    }
                });
            }
        });
        /* To Reset Modal value After modal hidden */
        $('#modal-default').on('hidden.bs.modal', function () {
            location.reload();
        });

    });
</script>

<div class="modal fade" id="modal-default">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="modal_title">Album Name is </h4>
            </div>
            <div class="modal-body" id="ajax_album_id_wise_all_song">
                <div class="box-body table-responsive" id="box_table">
                    <table class="table table-bordered" id="table_modal">
                        <thead>
                            <tr>
                                <th>SI#</th>
                                <th>Cover Images</th>
                                <th>Song Details</th>
                                <th>Artist</th>
                                <th>Release Date</th>
                                <th>Status</th>                                                                                    
                            </tr>
                        </thead>
                        <tbody id="modal_table_body">

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning pull-left" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->