<?php
namespace XoopsModules\Jill_query;

use XoopsModules\Tadtools\Utility;

/*
Update Class Definition

You may not change or alter any portion of this comment or credits of
supporting developers from this source code or any supporting source code
which is considered copyrighted (c) material of the original comment or credit
authors.

This program is distributed in the hope that it will be useful, but
WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * @license      http://www.fsf.org/copyleft/gpl.html GNU public license
 * @copyright    https://xoops.org 2001-2017 &copy; XOOPS Project
 * @author       Mamba <mambax7@gmail.com>
 */

/**
 * Class Update
 */
class Update
{
    //檢查`ispublic` enum('0','1') NOT NULL COMMENT 'public mode'
    public static function chk_chk11()
    {
        global $xoopsDB;
        $sql = "show columns from " . $xoopsDB->prefix("jill_query") . " where Field='ispublic' && Type=\"enum('0','1')\"";
        $result = $xoopsDB->query($sql) or Utility::web_error($sql);
        if (empty($result->num_rows)) {
            return false;
        }
        return true;
    }
    //修正`ispublic` enum('0','1','2') NOT NULL COMMENT 'public mode'
    public static function go_update11()
    {
        global $xoopsDB;
        $sql = "ALTER TABLE " . $xoopsDB->prefix("jill_query") . " CHANGE `ispublic` `ispublic` enum('0','1','2') NOT NULL COMMENT 'public mode' AFTER `passwd` ";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
        return true;
    }
    //檢查tag_sn 欄位 smallint(5)是否存在
    public static function chk_chk10()
    {
        global $xoopsDB;
        $sql    = 'SELECT count(`tag_sn`) FROM ' . $xoopsDB->prefix('jill_query');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return false;
        }

        return true;
    }

    public static function go_update10()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('jill_query') . " ADD `tag_sn` SMALLINT(5) UNSIGNED NOT NULL  COMMENT 'tag id'  AFTER `read_group` ";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
    }

    //新增標籤
    public static function chk_chk9()
    {
        global $xoopsDB;
        $sql    = 'SELECT count(*) FROM ' . $xoopsDB->prefix('jill_query_tags');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return false;
        }

        return true;
    }

    public static function go_update9()
    {
        global $xoopsDB;
        $sql = "CREATE TABLE " . $xoopsDB->prefix('jill_query_tags') . " (
            `tag_sn` smallint(5) UNSIGNED NOT NULL auto_increment COMMENT 'tag id',
            `tag` varchar(255) NOT NULL default ''  COMMENT 'tag',
            `font_color` varchar(255) NOT NULL default '' COMMENT 'font color',
            `color` varchar(255) NOT NULL default '' COMMENT 'background color',
            `enable` enum('0','1') NOT NULL default '1' COMMENT 'enabled',
            PRIMARY KEY  (`tag_sn`)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
    }

    //檢查qcsn 欄位為第一
    public static function chk_chk8()
    {
        global $xoopsDB;
        $sql                    = "SELECT ORDINAL_POSITION from information_schema.`COLUMNS` where `TABLE_NAME`='" . $xoopsDB->prefix("jill_query_col") . "' && `COLUMN_NAME`='qcsn' ";
        $result                 = $xoopsDB->query($sql) or Utility::web_error($sql);
        list($ORDINAL_POSITION) = $xoopsDB->fetchRow($result);
        if ($ORDINAL_POSITION == '1') {
            return false;
        }
        return true;
    }

    //修正qcsn 欄位為第一
    public static function go_update8()
    {
        global $xoopsDB;
        $sql = "ALTER TABLE " . $xoopsDB->prefix("jill_query_col") . " CHANGE `qcsn` `qcsn` int(10) unsigned NOT NULL COMMENT 'id' AUTO_INCREMENT FIRST,
        CHANGE `qsn` `qsn` int(10) unsigned NOT NULL COMMENT 'id' AFTER `qcsn` ";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
        return true;
    }
    //檢查qcsn 欄位 smallint(6)是否存在
    public static function chk_chk7()
    {
        global $xoopsDB;
        $sql    = "show columns from " . $xoopsDB->prefix("jill_query_col") . " where Field='qcsn' && Type='smallint(6) unsigned' ";
        $result = $xoopsDB->query($sql) or Utility::web_error($sql);
        if (empty($result->num_rows)) {
            return false;
        }
        return true;
    }

    //修正qcsn 欄位 smallint(6)，改為int(10)
    public static function go_update7()
    {
        global $xoopsDB;
        $sql = "ALTER TABLE " . $xoopsDB->prefix("jill_query_col") . " CHANGE `qcsn` `qcsn` int(10) unsigned NOT NULL COMMENT 'id' AUTO_INCREMENT FIRST ";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);

        $sql = "ALTER TABLE " . $xoopsDB->prefix("jill_query_col") . " CHANGE `qcSort` `qcSort` int(10) unsigned NOT NULL COMMENT 'sort order' AFTER `isShow` ";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
        return true;
    }

    //檢查某欄位是否存在
    public static function chk_chk6()
    {
        global $xoopsDB;
        $sql    = "select `read_group` from " . $xoopsDB->prefix("jill_query");
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }
    //執行更新
    public static function go_update6()
    {
        global $xoopsDB;
        $sql = "ALTER TABLE " . $xoopsDB->prefix("jill_query") . " ADD `read_group` varchar(255) DEFAULT '[\"2\",\"3\"]' COLLATE 'utf8_general_ci' NOT NULL COMMENT 'read groups'";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
        return true;
    }
    //檢查某欄位是否存在
    public static function chk_chk1()
    {
        global $xoopsDB;
        $sql    = "select `passwd` from " . $xoopsDB->prefix("jill_query");
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }
    //檢查某欄位是否存在
    public static function chk_chk5()
    {
        global $xoopsDB;
        $sql    = "select `isLike` from " . $xoopsDB->prefix("jill_query_col");
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }
    //執行更新
    public static function go_update5()
    {
        global $xoopsDB;

        $sql = "ALTER TABLE " . $xoopsDB->prefix("jill_query_col") . " ADD `isLike` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'keyword search' ";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
        return true;
    }
    //檢查某欄位是否存在
    public static function chk_chk2()
    {
        global $xoopsDB;
        $sql    = "select `ispublic` from " . $xoopsDB->prefix("jill_query");
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    //檢查某欄位是否存在
    public static function chk_chk3()
    {
        global $xoopsDB;
        $sql    = "select `uid` from " . $xoopsDB->prefix("jill_query_sn");
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    //檢查editorEmail 欄位 varchar(255) 是否存在
    public static function chk_chk4()
    {
        global $xoopsDB;
        $sql    = "show columns from " . $xoopsDB->prefix("jill_query") . " where Field='editorEmail' && Type='varchar(255)' ";
        $result = $xoopsDB->query($sql);
        return !empty($result->num_rows);
    }

    //執行更新
    public static function go_update1()
    {
        global $xoopsDB;
        $sql = "ALTER TABLE " . $xoopsDB->prefix("jill_query") . " ADD `passwd` varchar(255) COLLATE 'utf8_general_ci' NOT NULL COMMENT 'password'";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
        return true;
    }

    //執行更新
    public static function go_update2()
    {
        global $xoopsDB;
        $sql = "ALTER TABLE " . $xoopsDB->prefix("jill_query") . " ADD `ispublic` enum('0','1','2') COLLATE 'utf8_general_ci' NOT NULL COMMENT 'public mode' ";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
        return true;
    }

    //執行更新
    public static function go_update3()
    {
        global $xoopsDB, $xoopsUser;
        $sql = "ALTER TABLE " . $xoopsDB->prefix("jill_query_sn") . " ADD `uid` mediumint(8) unsigned NOT NULL default 0 COMMENT 'importer uid' ";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
        // 舊資料沒有匯入者，歸給執行升級的管理員；不把 uid 寫進欄位預設值
        $uid = is_object($xoopsUser) ? (int) $xoopsUser->uid() : 0;
        if ($uid) {
            $sql = "UPDATE " . $xoopsDB->prefix("jill_query_sn") . " SET `uid` = {$uid}";
            $xoopsDB->queryF($sql) or Utility::web_error($sql);
        }
        return true;
    }

    //修正editorEmail 欄位，改為text
    public static function go_update4()
    {
        global $xoopsDB;
        $sql = "ALTER TABLE " . $xoopsDB->prefix("jill_query") . " CHANGE `editorEmail` `editorEmail` text NOT NULL COMMENT 'undertaker emails' AFTER `directions` ";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
        return true;
    }

    // 刪除舊版留下的檔案與目錄（覆蓋升級不會移除）；舊入口檔沒有新版的權限與 token 檢查，不能留著
    public static function del_residue()
    {
        $paths = [
            // 2.5 以前
            'interface_menu.php',
            // 3.0 改寫前的入口檔與函式庫
            'function.php', 'function_block.php', 'redirect.php', 'save_col_val.php', 'excel_sample.php', 'excel_users.php', 'desktop.ini',
            'admin/change_enable.php', 'admin/export.php', 'admin/main_ajax.php', 'admin/save_qc_title.php', 'admin/save_sort.php', 'admin/setsearch.php',
            'class/Helper.php',
            // 3.0 改寫前的樣板
            'templates/b3', 'templates/b4', 'templates/b4.tpl', 'templates/blocks/b3', 'templates/blocks/b4', 'templates/blocks/b4.tpl',
            'templates/jill_query_adm_setsearch.tpl', 'templates/jill_query_form.tpl', 'templates/jill_query_list_data.tpl', 'templates/jill_query_show.tpl',
            // 未使用的樣式、圖片與佔位文件
            'css', 'images/icons', 'images/no.gif', 'images/yes.gif',
            'images/admin/button.png', 'images/admin/help.png', 'images/admin/xoopsmicrobutton.gif',
            'docs/credits.txt', 'docs/install.txt', 'docs/lang_diff.txt', 'docs/readme.txt',
        ];
        $dir = XOOPS_ROOT_PATH . '/modules/jill_query/';
        foreach ($paths as $path) {
            if (file_exists($dir . $path)) {
                Utility::rrmdir($dir . $path);
            }
        }
    }
}
