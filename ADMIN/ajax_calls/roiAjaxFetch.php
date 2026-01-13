<?php
include("../../conection.php");
$miscId = $_POST['miscId'];
$queryDetails = mysqli_query($con, "SELECT id,roiPercentDay90,roiPercentDay180,roiPercentDay360 FROM meddolic_config_misc_setting WHERE id='$miscId'");
$valDetails = mysqli_fetch_array($queryDetails);
?>
<div class="modal-content">
    <div class="modal-header" style="background-color: #5d9cec; color: #ffffff;">
        <h4 class="modal-title" id="myModalLabel">Roi Percent Edit</h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="removeModal()">x</button>
    </div>
    <form method="POST" action="roiSettingProcess">
        <div class="modal-body">
            <div class="form-group">
                <label class="control-label" for="inputSuccess">Roi Percent Day90</label>
                <input type="text" class="form-control" name="roiPercentDay90"
                    value="<?= $valDetails['roiPercentDay90'] ?>" required>
                <input type="hidden" name="miscId" value="<?= $miscId ?>" readonly>
            </div>
            <div class="form-group">
                <label class="control-label" for="inputSuccess">Roi Percent Day180</label>
                <input type="text" class="form-control" name="roiPercentDay180"
                    value="<?= $valDetails['roiPercentDay180'] ?>" required>
            </div>
            <div class="form-group">
                <label class="control-label" for="inputSuccess">Roi Percent Day360</label>
                <input type="text" class="form-control" name="roiPercentDay360"
                    value="<?= $valDetails['roiPercentDay360'] ?>" required>
            </div>
        </div>
        <div class="modal-footer" style="background-color: #ff902bb5;">
            <input type="submit" name="miscUpdate" class="btn btn-success" value="Save Change">
            <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="removeModal()">Close</button>
        </div>
    </form>
</div>