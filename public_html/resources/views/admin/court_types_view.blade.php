<style>
    .main-navigation-container ul {
        list-style: none;
        padding: 0;
        margin: 0;
        background: #3f6fb3;
    }

    .main-navigation-container ul li {
        display: block;
        position: relative;
        float: left;
        background: #3f6fb3;
    }

    /* This hides the dropdowns */

    .main-navigation-container li ul {
        display: none;
    }

    .main-navigation-container ul li a {
        display: block;
        padding: 1em;
        text-decoration: none;
        white-space: nowrap;
        color: #fff;
    }

    .main-navigation-container ul li a:hover {
        background: #3f6fb3;
    }

    /* Display the dropdown */

    .main-navigation-container li:hover>ul {
        display: block;
        position: relative;
    }

    .main-navigation-container li:hover li {
        float: none;
    }

    .main-navigation-container li:hover a {
        background: #3f6fb3;
    }

    .main-navigation-container li:hover li a:hover {
        background: #2c3e50;
    }

    .main-navigation-container .cc-main-navigation li ul li {
        border-top: 0;
    }

    /* Displays second level dropdowns to the right of the first level dropdown */

    .main-navigation-container ul ul ul {
        left: 100%;
        top: 0;
    }

    /* Simple clearfix */

    .main-navigation-container ul:before,
    .main-navigation-container ul:after {
        content: " ";
        /* 1 */
        display: table;
        /* 2 */
    }

    .main-navigation-container ul:after {
        clear: both;
    }
</style>

<div class="row" style="display: none;">
    <div class="col-md-12 main-navigation-container">
        <ul class="cc-main-navigation">
            <li><a href="{{url('admin/case-running')}}">Revisional Authority (1)</a></li>
            <li><a href="{{url('admin/case-running')}}">Joint Secretary (1)</a></li>
            <li><a href="{{url('admin/case-running')}}">Chairman (2)</a></li>
            <li><a href="{{url('admin/case-running')}}">Zonal Administrator</a>
                <ul>
                    <li><a href="{{url('admin/case-running')}}">Karachi</a></li>
                    <li><a href="{{url('admin/case-running')}}">Multan</a></li>
                    <li><a href="{{url('admin/case-running')}}">Lahore</a></li>
                    <li><a href="{{url('admin/case-running')}}">Gujranwala</a></li>
                    <li><a href="{{url('admin/case-running')}}">Nankana</a></li>
                    <li><a href="{{url('admin/case-running')}}">Faislabad</a></li>
                    <li><a href="{{url('admin/case-running')}}">Pindi</a></li>
                </ul>
            </li>
            <li><a href="{{url('admin/case-running')}}">District Administrators (0)</a>
                <ul>
                    <!-- <li><a href="#">DA-K1</a></li> -->
                    <li><a href="{{url('admin/case-running')}}">Lahore Zone</a>
                        <ul>
                            <li><a href="{{url('admin/case-running')}}">Lahore-I</a></li>
                            <li><a href="{{url('admin/case-running')}}">Lahore-II</a></li>
                            <li><a href="{{url('admin/case-running')}}">Kasur</a></li>
                        </ul>
                    </li>
                    <li><a href="{{url('admin/case-running')}}">Gujranwala Zone</a>
                        <ul>
                            <li><a href="{{url('admin/case-running')}}">Gujranwala</a></li>
                            <li><a href="{{url('admin/case-running')}}">Gujrat</a></li>
                            <li><a href="{{url('admin/case-running')}}">Sialkot</a></li>
                        </ul>
                    </li>
                    <li><a href="{{url('admin/case-running')}}">Nankana Zone</a>
                        <ul>
                            <li><a href="{{url('admin/case-running')}}">Nankana Sahib</a></li>
                            <li><a href="{{url('admin/case-running')}}">Sheikhupura</a></li>
                        </ul>
                    </li>
                    <li><a href="{{url('admin/case-running')}}">Faisalabad Zone</a>
                        <ul>
                            <li><a href="{{url('admin/case-running')}}">Faisalabad</a></li>
                            <li><a href="{{url('admin/case-running')}}">Jhang</a></li>
                            <li><a href="{{url('admin/case-running')}}">Okara</a></li>
                            <li><a href="{{url('admin/case-running')}}">Sargodha</a></li>
                        </ul>
                    </li>
                    <li><a href="{{url('admin/case-running')}}">Rawalpindi Zone</a>
                        <ul>
                            <li><a href="{{url('admin/case-running')}}">Rawalpindi</a></li>
                            <li><a href="{{url('admin/case-running')}}">Hassanabdal</a></li>
                            <li><a href="{{url('admin/case-running')}}">Peshawar</a></li>
                            <li><a href="{{url('admin/case-running')}}">Bannu</a></li>
                            <li><a href="{{url('admin/case-running')}}">Bhakkar</a></li>
                        </ul>
                    </li>
                    <li><a href="{{url('admin/case-running')}}">Multan Zone</a>
                        <ul>
                            <li><a href="{{url('admin/case-running')}}">Multan</a></li>
                            <li><a href="{{url('admin/case-running')}}">Bahawalpur</a></li>
                            <li><a href="{{url('admin/case-running')}}">Sahiwal</a></li>
                            <li><a href="{{url('admin/case-running')}}">Layyah</a></li>
                        </ul>
                    </li>
                    <li><a href="{{url('admin/case-running')}}">Karachi Zone</a>
                        <ul>
                            <li><a href="{{url('admin/case-running')}}">Karachi (R).</a></li>
                            <li><a href="{{url('admin/case-running')}}">Karachi (U)</a></li>
                            <li><a href="{{url('admin/case-running')}}">Quetta</a></li>
                            <li><a href="{{url('admin/case-running')}}">Hayderabad</a></li>
                            <li><a href="{{url('admin/case-running')}}">Sukkar</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</div>