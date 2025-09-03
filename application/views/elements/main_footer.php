<footer class="main-footer">
    <div class="pull-right hidden-xs">
        <b>
            <?php echo 'Memory Used  ' . $this->benchmark->memory_usage() . '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'; ?>
            <?php echo 'Served in  ' . $this->benchmark->elapsed_time() . '   second'; ?>
        </b>
    </div>
    <strong>Copyright &copy; <?php echo date('Y'); ?> <a href="http://ideas.mobioapp.com/">Baajna -- Mobioapp Limited.</a></strong> All Rights Reserved reserved.
</footer>
