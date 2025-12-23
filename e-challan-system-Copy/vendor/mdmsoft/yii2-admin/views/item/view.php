<?php

use mdm\admin\AnimateAsset;
use mdm\admin\components\ItemController;
use mdm\admin\models\AuthItem;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;
use yii\web\YiiAsset;
use yii\widgets\DetailView;

/* @var $this View */
/* @var $model AuthItem */
/* @var $context ItemController */

$context = $this->context;
$labels = $context->labels();
$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('rbac-admin', $labels['Items']), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

AnimateAsset::register($this);
YiiAsset::register($this);
$opts = Json::htmlEncode([
        'items' => $model->getItems(),
        'users' => $model->getUsers(),
        'getUserUrl' => Url::to(['get-users', 'id' => $model->name])
    ]);
$this->registerJs("var _opts = {$opts};");
$this->registerJs($this->render('_script.js'));
$animateIcon = ' <i class="glyphicon glyphicon-refresh glyphicon-refresh-animate"></i>';
?>
<style type="text/css">
    #list-users a{
            color: white;
         font-weight: bold;
         font-size: 13px;
         pointer-events: none;

    }
    #list-users label{
            color: #135064;

    }
</style>
<!-- <div class="row" >
 -->            <div class="card">
                <div class="card items" >
                                <div class="no-gutters row">
                                    <div class="col-md-12 col-lg-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-md-6">
                                                                <div><font size="5px">View</font></div>
                                                            </div>
                                                            <div class="col-md-6 text-right" >
                                                                     <a href="<?=Url::base()?>/admin/role/index" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
                                                                    </a>
                                                            </div>
                                                           
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                          
                                        </ul>
                                    </div> 
                                </div>
                            </div>





    <div class="card item" >
                <div class="card-body">                           

            <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                <div class="form-row">
            <table id="w0" class="table table-striped table-bordered detail-view"><tbody>
                <tr><th><div style="font-weight: bold;">Name</div></th><td><?= $model->name ?></td></tr>
                <tr><th><div style="font-weight: bold;">Description</div></th><td><?= $model->description ?></td></tr>
                <!-- <tr><th><div style="font-weight: bold;">User List</div></th><td><?= Yii::t('rbac-admin', 'Assigned users'); ?></td></tr> -->
                </tbody></table>
         </div>
        </div>
      </div>          
    </div>
    <!-- </div> -->
        

 <!-- <div class="row"> -->
     <!-- <div class="card"> -->
                               <!-- <br><br>  -->
    <!-- <div class="row"> -->
    <!-- <div class="col-lg-12"> -->
    <div class="card items">
         <div class="card-body">      
      <!-- <div class="content"> -->
    <form id='roleform' method=post action='assign?id=<?=$model->name?>'>
    <table id="dtable" class="table  table-striped table-bordered">
    <thead>
    <tr><th></th><th>Modules</th><th><input class="create top_create" type=checkbox > Create & Update</th><th><input class="view top_view" type=checkbox > View</th><th><input class="delete top_delete" type=checkbox > Delete</th><th><input class="others top_others" type=checkbox > Others</th></tr>
    </thead>
    <tbody>

         <tr><td><input type="checkbox" id="customeradd" class="select_index" name="role[]" value="/master/user-details/index" <?=in_array("/master/user-details/index",$authchild)?'checked':''?>></td><td>User Details</td><td><input type="checkbox" id="customeradd" class="select_any createpage foredit" name="role[]" value="/master/user-details/create" <?=in_array("/master/user-details/create",$authchild)?'checked':''?>><br><input type="checkbox"  id="customeredit" hidden="true" class="select_any createpage" name="role[]" value="/master/user-details/update" <?=in_array("/master/user-details/update",$authchild)?'checked':''?> ></td><td><input type="checkbox" id="customerview" class="select_any viewpage" name="role[]" value="/master/user-details/view" <?=in_array("/master/user-details/view",$authchild)?'checked':''?>></td><td><input type="checkbox" id="customerdelete" class="select_any deletepage" name="role[]" value="/master/user-details/delete" <?=in_array("/master/user-details/delete",$authchild)?'checked':''?>></td><td></td></tr>



          <tr><td><input type="checkbox" id="officeindex" class="select_index" name="role[]" value="/master/head-offices/index" <?=in_array("/master/head-offices/index",$authchild)?'checked':''?>></td><td>Head Offices</td><td><input type="checkbox" id="officeadd" class="select_any createpage foredit" name="role[]" value="/master/head-offices/create" <?=in_array("/master/head-offices/create",$authchild)?'checked':''?>><br><input type="checkbox"  id="officeedit" hidden="true" class="select_any createpage" name="role[]" value="/master/head-offices/update" <?=in_array("/master/head-offices/update",$authchild)?'checked':''?> ></td><td><input type="checkbox" id="officeview" class="select_any viewpage" name="role[]" value="/master/head-offices/view" <?=in_array("/master/head-offices/view",$authchild)?'checked':''?>></td><td><input type="checkbox" id="officedelete" class="select_any deletepage" name="role[]" value="/master/head-offices/delete" <?=in_array("/master/head-offices/delete",$authchild)?'checked':''?>></td><td></td></tr>


           <tr><td><input type="checkbox" id="typeindex" class="select_index" name="role[]" value="/master/violation-type/index" <?=in_array("/master/violation-type/index",$authchild)?'checked':''?>></td><td>Violation Types</td><td><input type="checkbox" id="typeadd" class="select_any createpage foredit" name="role[]" value="/master/violation-type/create" <?=in_array("/master/violation-type/create",$authchild)?'checked':''?>><br><input type="checkbox"  id="typeedit" hidden="true" class="select_any createpage" name="role[]" value="/master/violation-type/update" <?=in_array("/master/violation-type/update",$authchild)?'checked':''?> ></td><td><input type="checkbox" id="typeview" class="select_any viewpage" name="role[]" value="/master/violation-type/view" <?=in_array("/master/violation-type/view",$authchild)?'checked':''?>></td><td></td><td></td></tr>


            <tr><td><input type="checkbox" id="offenceindex" class="select_index" name="role[]" value="/master/challanlist/index" <?=in_array("/master/challanlist/index",$authchild)?'checked':''?>></td><td>Offences</td><td></td><td><input type="checkbox" id="offenceview" class="select_any viewpage" name="role[]" value="/master/challanlist/view" <?=in_array("/master/challanlist/view",$authchild)?'checked':''?>></td><td></td><td><input type="checkbox" id="offenceverify" class="select_any verifypage" name="role[]" value="/master/challanlist/verify" <?=in_array("/master/challanlist/verify",$authchild)?'checked':''?>></td></tr>


            <tr><td><input type="checkbox" id="settingindex" class="select_index" name="role[]" value="/master/settings/update" <?=in_array("/master/settings/update",$authchild)?'checked':''?>></td><td>Settings</td><td><input type="checkbox" id="typeadd" class="select_any createpage foredit" name="role[]" value="/master/settings/update" <?=in_array("/master/settings/update",$authchild)?'checked':''?>></td><td></td><td></td><td></td></tr>




    </tbody>   



</table>
     <button type=submit class='btn btn-pri btn-rounded' style="margin:auto;display:block;width: 12%;"><i class="fa fa-check-square-o" aria-hidden="true" ></i> Submit</button>
  <!-- <input type=submit style="margin:auto;display:block;width: 10%;" class="btn btn-oval btn-info">            -->
</form> 

</div>
</div>            
</div>
</div>


<?php ob_start();?>
<script type="text/javascript">
 $(function() {

checktop();
 $('.select_index').click(function()
    {
        if($(this).is(":checked"))
        {
            $(this).parent().siblings().children('.select_any').prop('checked', true);
        }
        else
        {
            $(this).parent().siblings().children('.select_any').prop('checked', false);
        }
        checktop();
    })

    $('.select_any').click(function()
    {
        var count = 0;
            if($(this).is(":checked"))
            {
                count = count+1;
            }
        $(this).parent().siblings().children('.select_any').each(function()
        {
            if($(this).is(":checked"))
            {
                count = count+1;
            }  
        })
        if(count>0)
        {
            $(this).parent().siblings().children('.select_index').prop('checked', true);
        }
        else
        {
            $(this).parent().siblings().children('.select_index').prop('checked', false);
        }
    })

    $('.createpage').click(function()
    {
        $('.top_create').prop('checked',false);
        
    })
     $('.foredit').click(function()
    {
        if($(this).is(":checked"))
        {
            $(this).siblings('.select_any').prop('checked',true);
        }
        else
        {
            $(this).siblings('.select_any').prop('checked',false);
        }
        
    }) 

    $('.forview').click(function()
    {
        if($(this).is(":checked"))
        {
            $(this).siblings('.select_any').prop('checked',true);
        }
        else
        {
            $(this).siblings('.select_any').prop('checked',false);
        }
        
    })

     $('.top_create').click(function()
    {
        if($(this).is(":checked"))
        {
            // $('.select_index').each(function()
            // {
            //     $(this).prop('checked',true);
            // })
            $('.createpage').each(function()
            {
                $(this).prop('checked',true);
                var from = $(this);
                checkindex(from);
            })
        }
        else
        { 
            $('.createpage').each(function()
            {
                $(this).prop('checked',false);
                var from = $(this);
                checkindex(from);
            })
        } 
    })

    function checkindex(from)
    {
        var count = 0;
            if(from.is(":checked"))
            {
                count = count+1;
            }
            from.parent().siblings().children('.select_any').each(function()
            {
                if($(this).is(":checked"))
                {
                    count = count+1;
                }  
            })
            if(count>0)
            {
                from.parent().siblings().children('.select_index').prop('checked', true);
            }
            else
            {
                from.parent().siblings().children('.select_index').prop('checked', false);
            }
    }   

//FOR VIEW PAGES

    $('.viewpage').click(function()
    {
        $('.top_view').prop('checked',false);
    })

    $('.top_view').click(function()
    {
        if($(this).is(":checked"))
        {
            // $('.select_index').each(function()
            // {
            //     $(this).prop('checked',true);
            // })
            $('.viewpage').each(function()
            {
                $(this).prop('checked',true);
                var from = $(this);
                checkindex(from);
            })
        }
        else
        { 
            $('.viewpage').each(function()
            {
                $(this).prop('checked',false);
                var from = $(this);
                checkindex(from);
                // alert('returns');
            })
        } 
    }) 

//FOR DELETE PAGE

    $('.deletepage').click(function()
    {
        $('.top_delete').prop('checked',false);
    })

    $('.top_delete').click(function()
    {
        if($(this).is(":checked"))
        {
            // $('.select_index').each(function()
            // {
            //     $(this).prop('checked',true);
            // })
            $('.deletepage').each(function()
            {
                $(this).prop('checked',true);
                var from = $(this);
                checkindex(from);
            })
        }
        else
        { 
            $('.deletepage').each(function()
            {
                $(this).prop('checked',false);
                var from = $(this);
                checkindex(from);
                // alert('returns');
            })
        } 
    })

    //FOR OTHERS PAGES

    $('.verifypage').click(function()
    {
        $('.top_others').prop('checked',false);
    })

    $('.top_others').click(function()
    {
        if($(this).is(":checked"))
        {
            // $('.select_index').each(function()
            // {
            //     $(this).prop('checked',true);
            // })
            $('.verifypage').each(function()
            {
                $(this).prop('checked',true);
                var from = $(this);
                checkindex(from);
            })
        }
        else
        { 
            $('.verifypage').each(function()
            {
                $(this).prop('checked',false);
                var from = $(this);
                checkindex(from);
                // alert('returns');
            })
        } 
    })

    $('.foredit').click(function()
    {

        checktop();
    })

    $('.viewpage').click(function()
    {
        
        checktop();
    })

    $('.deletepage').click(function()
    {
        
        checktop();
    })
    $('.verifypage').click(function()
    {
        
        checktop();
    })
function checktop()
{
    var from = 0;
    var count = 0;
    $('.foredit').each(function()
    {
        from = from + 1;
        if($(this).is(":checked"))
        {
            count = count+1;
        }
        if(count==from)
            $(this).parent().parent().parent().siblings().children().children().children('.top_create').prop('checked', true);
        else
            $(this).parent().parent().parent().siblings().children().children().children('.top_create').prop('checked', false);
    })


     var from = 0;
     var count = 0;
    $('.viewpage').each(function()
    {
        
        from = from + 1;
        if($(this).is(":checked"))
        {
            count = count+1;
        }
        if(count==from)
        {
            $(this).parent().parent().parent().siblings().children().children().children('.top_view').prop('checked', true);
        }
        else
            $(this).parent().parent().parent().siblings().children().children().children('.top_view').prop('checked', false);
    })


     var from = 0;
     var count = 0;
    $('.deletepage').each(function()
    {
        
        from = from + 1;
        if($(this).is(":checked"))
        {
            count = count+1;
        }
        if(count==from)
            $(this).parent().parent().parent().siblings().children().children().children('.top_delete').prop('checked', true);
        else
            $(this).parent().parent().parent().siblings().children().children().children('.top_delete').prop('checked', false);
    })

    var from = 0;
    var count = 0;
    $('.verifypage').each(function()
    {
        
        from = from + 1;
        if($(this).is(":checked"))
        {
            count = count+1;
        }
        if(count==from)
            $(this).parent().parent().parent().siblings().children().children().children('.top_others').prop('checked', true);
        else
            $(this).parent().parent().parent().siblings().children().children().children('.top_others').prop('checked', false);
    })
}

})

</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>  