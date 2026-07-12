<div class="" style="margin:15px auto 0 auto;position: relative;">




<?php 

if (isset($_POST['css'])) {
  $ar = array('css'=>$_POST['css']);
  $db->qedit('settings',$ar,'id',1);
}



$css = $db->getonecol('css','settings','id',1);
?>


<div class="" style="">


<form method="post">
  <div class="form-group editor-container">
    <textarea class="form-control" id="css-editor" name="css"><?php echo $css;?></textarea>
  </div>
  <div class="form-group">
    <button class="btn btn-success" name="btn" style="position:absolute;top: 0;right: 0;" type="submit">Save</button>
  </div>
</form>


</div>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.css">
    <style>
      .mainbody{
        min-height: 500px!important;
      }
      #main-footer{
        display: none;
      }
        .editor-container {
            display: flex;
            margin: 10px;
            border: 1px solid #ddd;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .CodeMirror {
            flex: 1;
            border-right: 1px solid #ddd;
            min-height: 570px;
        }
        #preview {
            flex: 1;
            border: none;
        }
        .CodeMirror-matchingbracket {
            background: #bf0707;
        }
    </style>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/css/css.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/edit/closebrackets.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/edit/matchbrackets.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const editor = CodeMirror.fromTextArea(document.getElementById('css-editor'), {
        mode: 'css',
        lineNumbers: true,
        autoCloseBrackets: true,
        matchBrackets: true,
        theme: 'default',
        lineWrapping: true
    });
});

</script>
