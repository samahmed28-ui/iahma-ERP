<div id="layoutSidenav_nav">
  <?php $page = substr($_SERVER['SCRIPT_NAME'], strrpos($_SERVER['SCRIPT_NAME'],"/")+1); ?>               
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link <?=  $page == "index.php" || $page == "addpayment.php"? 'active bg-gradient-primary':''; ?>" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                       
                            <div class="sb-sidenav-menu-heading">Interface</div>
                            
                       <?php if($_SESSION['auth_role']=='1') :?>
                        
                            <a class="nav-link <?=  $page == "linkstatus.php" || $page == "addlink.php" || $page == "linkpinfo.php" || $page == "alloperator.php" || $page == "operatorstatus.php" || $page == "terminated.php" ? 'active':''; ?> collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                LINKS INFO
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse <?=  $page == "linkstatus.php" || $page == "addlink.php" || $page == "linkpinfo.php" || $page == "alloperator.php" || $page == "operatorstatus.php" || $page == "terminated.php" ? 'show':''; ?> " id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link <?=  $page == "linkstatus.php" || $page == "addlink.php" || $page == "linkpinfo.php" || $page == "terminated.php" ? 'active':''; ?> collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                        LINK STATUS
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse <?=  $page == "linkstatus.php" || $page == "addlink.php" || $page == "linkpinfo.php" || $page == "terminated.php" ? 'show':''; ?> " id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link <?=  $page == "addlink.php" ? 'active':''; ?> " href="addlink.php">ADD RECORD</a>
                                            <a class="nav-link <?=  $page == "linkpinfo.php" ? 'active':''; ?> " href="linkpinfo.php">PENDING INFO</a>
                                            <a class="nav-link <?=  $page == "terminated.php" ? 'active':''; ?> " href="terminated.php">TERMINATED</a>	
											<a class="nav-link <?=  $page == "linkstatus.php" ? 'active':''; ?> " href="linkstatus.php">ALL RECORDS</a>
                                        </nav>
                                    </div>
                                    <a class="nav-link <?=  $page == "alloperator.php" || $page == "operatorstatus.php" ? 'active':''; ?> collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                                        OPERATOR
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse <?=  $page == "alloperator.php" || $page == "operatorstatus.php" ? 'show':''; ?> " id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="401.html">ADD RECORD</a>
                                            <a class="nav-link <?=  $page == "operatorstatus.php" ? 'active':''; ?>" href="operatorstatus.php">PENDING INFO</a>
                                            <a class="nav-link <?=  $page == "alloperator.php" ? 'active':''; ?> " href="alloperator.php">ALL RECORD</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>
                      <?php elseif($_SESSION['auth_role']=='2') :?>
                           
                            <a class="nav-link <?=  $page == "postatus.php" || $page == "viewallpo.php" || $page == "renewalstatus.php"|| $page == "renewpo.php" || $page == "addpo.php"? 'active':''; ?> collapsed " href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-tasks-alt"></i></div>
                                PO STATUS
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse <?=  $page == "postatus.php" || $page == "viewallpo.php" || $page == "renewalstatus.php" || $page == "renewpo.php" || $page == "addpo.php" ? 'show':''; ?> " id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link <?=  $page == "postatus.php" || $page == "addpo.php"? 'active':''; ?>" href="postatus.php">PENDING </a>
                                    <a class="nav-link <?=  $page == "renewalstatus.php" || $page == "renewpo.php"? 'active':''; ?>" href="renewalstatus.php">PO RENEWAL</a>
                                    <a class="nav-link <?=  $page == "viewallpo.php"? 'active':''; ?>" href="viewallpo.php">VIEW ALL POS</a>
                                </nav>
                            </div>
							 
							 <a class="nav-link <?=  $page == "invoicestatus.php" || $page == "viewallinvoice.php" || $page == "reinvoice.php" ? 'active':''; ?> collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseInvoice" aria-expanded="false" aria-controls="collapseInvoice">
                                <div class="sb-nav-link-icon"><i class="fas fa-list"></i></div>
                                INVOICE STATUS
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse <?=  $page == "invoicestatus.php" || $page == "viewallinvoice.php" ||$page == "reinvoice.php" ? 'show':''; ?> " id="collapseInvoice" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link <?=  $page == "invoicestatus.php"? 'active':''; ?>" href="invoicestatus.php">PENDING </a>
                                    <a class="nav-link <?=  $page == "reinvoice.php"? 'active':''; ?>" href="reinvoice.php">RE_INVOICE </a>
                                    <a class="nav-link <?=  $page == "viewallinvoice.php"? 'active':''; ?>" href="viewallinvoice.php">ALL INVOICES</a>
                                </nav>
                            </div>

                            <a class="nav-link <?=  $page == "paymentstatus.php" || $page == "viewallpayment.php" || $page == "receivepayment.php" ? 'active':''; ?> collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePayment" aria-expanded="false" aria-controls="collapsePayment">
                                <div class="sb-nav-link-icon"><i class="fas fa-th-large"></i></div>
                                PAYMENT STATUS
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse <?=  $page == "paymentstatus.php" || $page == "viewallpayment.php" || $page == "receivepayment.php" ? 'show':''; ?> " id="collapsePayment" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link <?=  $page == "paymentstatus.php" || $page == "receivepayment.php" ? 'active':''; ?>" href="paymentstatus.php">PENDING PAYMENT</a>
                                    <a class="nav-link <?=  $page == "viewallinvoice.php"? 'active':''; ?>" href="viewallpayment.php">ALL PAYMENT</a>
                                </nav>
                            </div>

                            <a class="nav-link <?=  $page == "addexpense.php" || $page == "viewallexpense.php" ? 'active':''; ?> collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseExpense" aria-expanded="false" aria-controls="collapseExpense">
                                <div class="sb-nav-link-icon"><i class="fas fa-tasks-alt"></i></div>
                                EXPENSE STATUS
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse <?=  $page == "addexpensestatus.php" || $page == "viewallexpense.php" ? 'show':''; ?> " id="collapseExpense" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link <?=  $page == "addexpensestatus.php"? 'active':''; ?>" href="addexpensestatus.php">ADD EXPENSE</a>
                                    <a class="nav-link <?=  $page == "viewallexpense.php"? 'active':''; ?>" href="viewallexpense.php">ALL EXPENSE</a>
                                </nav>
                            </div>
                            <?php elseif($_SESSION['auth_role']=='3') :?>
                            
                            <a class="nav-link <?=  $page == "monthwise.php" || $page == "finicialyear.php" || $page == "allreport.php" ? 'active':''; ?> collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseReport" aria-expanded="false" aria-controls="collapseRport">
                                <div class="sb-nav-link-icon"><i class="fas fa-th"></i></div>
                                REPORTS 
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                           
                            <div class="collapse <?=  $page == "monthwise.php" || $page == "finicialyear.php" || $page == "allreport.php" ? 'show':''; ?> " id="collapseReport" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link <?=  $page == "monthwise.php"? 'active':''; ?>" href="monthwise.php">MONTH WISE</a>
                                    <a class="nav-link <?=  $page == "finicialyear.php"? 'active':''; ?>" href="finicialyear.php">FINICIAL YEAR</a>
                                    <a class="nav-link <?=  $page == "allreport.php"? 'active':''; ?>" href="allreport.php"> ALL</a>
                                </nav>
                            </div>
                            
                             
                            <div class="sb-sidenav-menu-heading">Addons</div>
                            <a class="nav-link <?=  $page == "chart.php"  ? 'active':''; ?> " href="chart.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Charts
                            </a>
                           
                        </div>
                        
                    </div>
                      <?php else :?>
                         <?php endif;?>
                    <div class="sb-sidenav-footer">
                    <?php if(isset($_SESSION['auth_user'])) :?>
                        <div class="small">Logged in as:</div>
                        <?= $_SESSION['auth_user']['user_fullname'];?>
                       <?php else :?>
                         <?php endif;?> 
                    </div>
                </nav>
            </div>