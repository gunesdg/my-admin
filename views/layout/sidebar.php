<aside class="main-sidebar">
    <section class="sidebar">
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MENÜ</li>

            <li class="active"><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
                <a href="/"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
            </li>

            <li class="treeview">
                <a href="#">
                    <i class="fa fa-tasks"></i> <span>Görevler</span>
                    <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="/gorevler.php"><i class="fa fa-circle-o"></i> Tüm görevler</a></li>
                    <li><a href="/gorev-ekle.php"><i class="fa fa-circle-o"></i> Yeni görev</a></li>
                    <li><a href="/gorevler.php?durum=tamamlandi"><i class="fa fa-circle-o"></i> Tamamlananlar</a></li>
                </ul>
            </li>

            <li>
                <a href="/takvim.php"><i class="fa fa-calendar"></i> <span>Takvim</span></a>
            </li>

            <li>
                <a href="/mailbox.php">
                    <i class="fa fa-envelope"></i> <span>Mailbox</span>
                    <span class="pull-right-container">
                <small class="label pull-right bg-green">3</small>
            </span>
                </a>
            </li>

            <li class="header">ÖNCELİKLER</li>
            <li><a href="/gorevler.php?oncelik=yuksek"><i class="fa fa-circle-o text-red"></i> <span>Yüksek</span></a></li>
            <li><a href="/gorevler.php?oncelik=orta"><i class="fa fa-circle-o text-yellow"></i> <span>Orta</span></a></li>
            <li><a href="/gorevler.php?oncelik=dusuk"><i class="fa fa-circle-o text-aqua"></i> <span>Düşük</span></a></li>
        </ul>
    </section>
</aside>