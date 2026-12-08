<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<link href="<?php echo module_dir_url(SITEPHOTOS_MODULE_NAME, 'assets/css/timeline.css'); ?>?v=<?php echo SITEPHOTO_REVISION; ?>" rel="stylesheet" type="text/css"/>
<?php $module_name = 'site_timeline_photos'; ?>

<div class="row mtop20">
    <?php
    $areas = get_area_project_wise();
    ?>
    <div class="col-md-3">
        <?php echo render_input('timeline_search', '', '', '', ['placeholder' => 'Search photos...']); ?>
    </div>
    <div class="col-md-3 form-group">
        <?php
        $timeline_interval = [
            ['id' => 'day', 'name' => _l('Day')],
            ['id' => 'week', 'name' => _l('Week')],
            ['id' => 'month', 'name' => _l('Month')],
            ['id' => 'custom_range', 'name' => _l('Custom Range')],
        ];
        echo render_select('timeline_interval', $timeline_interval, ['id', 'name'], '', 'month', ['data-width' => '100%', 'data-none-selected-text' => _l('Select Interval')], [], 'no-mbot', '', false);
        ?>
    </div>
    <div class="col-md-2 form-group custom_range_field hide">
        <?php echo render_date_input('timeline_from_date', '', '', ['placeholder' => 'From Date']); ?>
    </div>
    <div class="col-md-2 form-group custom_range_field hide">
        <?php echo render_date_input('timeline_to_date', '', '', ['placeholder' => 'To Date']); ?>
    </div>
    <div class="col-md-3 form-group">
        <?php
        $area_filter = get_module_filter($module_name, 'area');
        $area_filter_val = !empty($area_filter) ? explode(",", $area_filter->filter_value) : [];
        echo render_select('timeline_area[]', $areas, array('id', 'area_name'), '', $area_filter_val, array('data-width' => '100%', 'data-none-selected-text' => _l('Areas'), 'multiple' => true, 'data-actions-box' => true), array(), 'no-mbot', '', false);
        ?>
    </div>
    <div class="col-md-3 form-group">
        <?php
        $rfi_filter = get_module_filter($module_name, 'rfi');
        $rfi_filter_val = !empty($rfi_filter) ? explode(",", $rfi_filter->filter_value) : [];
        echo render_select('timeline_rfi[]', $rfis, array('ticketid', 'subject'), '', $rfi_filter_val, array('data-width' => '100%', 'data-none-selected-text' => _l('RFI'), 'multiple' => true, 'data-actions-box' => true), array(), 'no-mbot', '', false);
        ?>
    </div>
    <div class="col-md-3 form-group">
        <?php
        $drawing_filter = get_module_filter($module_name, 'drawing');
        $drawing_filter_val = !empty($drawing_filter) ? explode(",", $drawing_filter->filter_value) : [];
        echo render_select('timeline_drawing[]', $drawings, array('id', 'name'), '', $drawing_filter_val, array('data-width' => '100%', 'data-none-selected-text' => _l('Drawings'), 'multiple' => true, 'data-actions-box' => true), array(), 'no-mbot', '', false);
        ?>
    </div>
    <div class="col-md-1 form-group">
        <a href="javascript:void(0)" class="btn btn-info btn-icon reset_all_filters">
           <?php echo _l('reset_filter'); ?>
        </a>
    </div>
    <?php
    if (has_permission('sitephotos', '', 'create') || is_admin()) { ?>
        <div class="col-md-2 form-group">
            <button type="button" class="btn btn-primary" id="upload_timeline_photos">
                <i class="fa fa-upload"></i> Upload Photos
            </button>
        </div>
    <?php } ?>
</div>

<div class="row mtop20">
    <div class="col-md-12">
        <div class="selection_toolbar hide">
            <span><strong id="selected_count">0</strong> selected</span>
            <div>
                <button type="button" class="btn btn-default btn-sm" id="email_selected">
                    <i class="fa fa-envelope"></i> Email
                </button>
                <button type="button" class="btn btn-default btn-sm" id="download_selected">
                    <i class="fa fa-download"></i> Download
                </button>
                <?php
                if (has_permission('sitephotos', '', 'delete') || is_admin()) { ?>
                    <button type="button" class="btn btn-danger btn-sm" id="delete_selected">
                        <i class="fa fa-trash"></i> Delete
                    </button>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="row mtop20">
    <div class="col-md-12">
        <div id="gallery"></div>
    </div>
    <div class="col-md-12">
        <div class="empty_gallery hide">
            <i class="fa fa-picture-o"></i>
            <h4>No photos found</h4>
            <p>Upload your first site photo to start the timeline.</p>
        </div>
    </div>
</div>

<div class="modal fade" id="upload_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="upload_form" enctype="multipart/form-data">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Upload Site Photos</h4>
                </div>
                <div class="modal-body">
                    <div class="dropzone" id="dropzone">
                        <i class="fa fa-cloud-upload fa-3x"></i>
                        <h4>Drag & Drop photos here</h4>
                        <p>or click to select files</p>
                        <input type="file" name="files[]" id="files" multiple accept="image/*">
                    </div>
                    <div id="file_preview" class="row mtop15"></div>
                    <div class="row mtop15">
                        <div class="col-md-6">
                            <?php echo render_input('title', _l('Title'), '', 'text', array('placeholder' => 'Photo title')); ?>
                        </div>

                        <div class="col-md-6">
                            <?php
                            echo render_select('area[]', $areas, array('id', 'area_name'), 'Area', array(), array('data-width' => '100%', 'data-none-selected-text' => _l('Areas'), 'multiple' => true, 'data-actions-box' => true), array(), 'no-mbot', '', false);
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <?php
                            echo render_select('rfi[]', $rfis, array('ticketid', 'subject'), 'RFI', array(), array('data-width' => '100%', 'data-none-selected-text' => _l('RFI'), 'multiple' => true, 'data-actions-box' => true), array(), 'no-mbot', '', false);
                            ?>
                        </div>
                        <div class="col-md-6">
                            <?php
                            echo render_select('drawing[]', $drawings, array('id', 'name'), 'Drawing', array(), array('data-width' => '100%', 'data-none-selected-text' => _l('Drawings'), 'multiple' => true, 'data-actions-box' => true), array(), 'no-mbot', '', false);
                            ?>
                        </div>
                    </div>
                    <div class="row mtop15">
                        <div class="col-md-12">
                            <?php echo render_textarea('description', _l('Description'), '', array('rows' => 3)); ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-upload"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="view_modal">
    <div class="modal-dialog" role="document" style="width: 98%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="view_title"></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <h4>File Information</h4>
                        <hr>
                        <form id="edit_form">
                            <input type="hidden" name="edit_id" id="edit_id">

                            <div class="mtop10">
                                <?php echo render_input('edit_title', _l('Title'), '', 'text', array('placeholder' => 'Photo title')); ?>
                            </div>

                            <div class="mtop15">
                                <?php echo render_textarea('edit_description', _l('Description'), '', array('rows' => 5)); ?>
                            </div>

                            <div class="mtop15">
                                <?php
                                echo render_select('edit_area[]', $areas, array('id', 'area_name'), 'Area', array(), array('data-width' => '100%', 'data-none-selected-text' => _l('Areas'), 'multiple' => true, 'data-actions-box' => true), array(), 'no-mbot', '', false);
                                ?>
                            </div>

                            <div class="mtop15">
                                <?php
                                echo render_select('edit_rfi[]', $rfis, array('ticketid', 'subject'), 'RFI', array(), array('data-width' => '100%', 'data-none-selected-text' => _l('RFI'), 'multiple' => true, 'data-actions-box' => true), array(), 'no-mbot', '', false);
                                ?>
                            </div>

                            <div class="mtop15">
                                <?php
                                echo render_select('edit_drawing[]', $drawings, array('id', 'name'), 'Drawing', array(), array('data-width' => '100%', 'data-none-selected-text' => _l('Drawings'), 'multiple' => true, 'data-actions-box' => true), array(), 'no-mbot', '', false);
                                ?>
                            </div>

                            <div class="mtop15 file_meta">
                                <p><strong>Uploaded On:</strong></p>
                                <p><span id="uploaded_on">-</span></p>
                            </div>

                            <div class="mtop10 file_meta">
                                <p><strong>Uploaded By:</strong></p>
                                <p><span id="uploaded_by_name">-</span></p>
                            </div>

                            <div class="mtop20">
                                <?php
                                if (has_permission('sitephotos', '', 'edit') || is_admin()) { ?>
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                <?php } ?>
                                <a id="single_email" href="#" class="btn btn-default">
                                    <i class="fa fa-envelope"></i> Email
                                </a>
                                <a id="single_download" href="#" class="btn btn-default">
                                    <i class="fa fa-download"></i> Download
                                </a>
                                <?php
                                if (has_permission('sitephotos', '', 'delete') || is_admin()) { ?>
                                    <a id="single_delete" href="#" class="btn btn-danger">
                                        <i class="fa fa-trash"></i> Delete
                                    </a>
                                <?php } ?>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4 text-center">
                        <img id="view_image" src="" class="img-responsive view_image">
                    </div>
                    <div class="col-md-4">
                        <div class="timeline_comments_wrapper">
                            <h4>Comments</h4>
                            <hr>
                            <div id="timeline_comments_list" class="timeline_comments_list">
                                <div class="timeline_comments_loading">
                                    <i class="fa fa-spinner fa-spin"></i>
                                    Loading comments...
                                </div>
                            </div>
                            <div class="timeline_add_comment">
                                <form id="timeline_comment_form">
                                    <input type="hidden" id="comment_photo_id" value="">
                                    <div class="form-group">
                                        <label for="timeline_comment">
                                            Add Comment
                                        </label>
                                        <textarea id="timeline_comment" name="comment" class="form-control" rows="4" placeholder="Write a comment..."></textarea>
                                    </div>
                                    <div class="text-right">
                                        <button type="submit" id="add_comment_btn" class="btn btn-primary">
                                            <i class="fa fa-paper-plane"></i>
                                            Add Comment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal share_document" id="share_document_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <?php echo form_open(admin_url('sitephotos/share_timeline'), array('id' => 'share_document_form')); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title add-title title1"><?php echo _l('Share file'); ?></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <label for="share_to_staff" class="control-label clearfix"><?php echo _l('Share to') ?></label>
                        <div class="radio-toolbar">
                            <input type="radio" id="share_to_staff" name="share_to" value="staff" checked>
                            <label for="share_to_staff"><i class="fa fa-user-circle"></i> <?php echo _l('Staff') ?></label>
                            <input type="radio" id="share_to_vendor" name="share_to" value="vendor">
                            <label for="share_to_vendor"><i class="fa fa-user-o"></i> <?php echo _l('Vendor') ?></label>
                        </div>
                    </div>
                    <div class="col-md-12 staff_fr">
                        <?php echo render_select('staff[]', $staffs, array('staffid', array('firstname', 'lastname')), '<small class="req text-danger">* </small>' . _l('Staff'), '', ['multiple' => 1, 'required' => true, 'data-actions-box' => true], [], '', '', false); ?>
                    </div>
                    <div class="col-md-12 vendor_fr hide">
                        <?php echo render_select('vendor[]', $vendors, array('userid', 'company'), '<small class="req text-danger">* </small>' . _l('Vendor'), '', ['multiple' => 1, 'data-actions-box' => true], [], '', '', false); ?>
                        <div class="vendor_basic_details"></div>
                        <div class="col-md-12 vendor_contact"></div>
                    </div>
                    <div class="col-md-12">
                        <?php echo render_textarea('message', 'Message'); ?>
                    </div>
                    <div id="share_document_ids"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="submit" class="btn btn-primary" id="share_document_submit"><i class="fa fa-paper-plane"></i> <?php echo _l('Share'); ?></button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>