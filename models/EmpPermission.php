<?php

use JetBrains\PhpStorm\Pure;

class  EmpPermission
{
    public static function isAdmin($role="Admin"):bool{ return (get_session('role')==$role);}
    public static function isDeleteEmp():bool{ return (self::isAdmin() or  in_array(EmpRole::DeleteEmployee->name,get_permissions()));}
    public static function isChangeRoleEmp():bool{ return (self::isAdmin() or  in_array(EmpRole::ChangeRoleEmployee->name,get_permissions()));}
    public static function isManageRoles():bool{ return (self::isAdmin() or  in_array(EmpRole::ManageRoles->name,get_permissions()));}
    public static function isAcceptRequest():bool{ return (self::isAdmin() or  in_array(EmpRole::AcceptRequests->name,get_permissions()));}
    public static function isBlockStudent():bool{ return (self::isAdmin() or  in_array(EmpRole::BlockStudent->name,get_permissions()));}

    // parking
    public static function isAddParking():bool{ return (self::isAdmin() or  in_array(EmpRole::AddParking->name,get_permissions()));}
    public static function isEditParking():bool{ return (self::isAdmin() or  in_array(EmpRole::EditParking->name,get_permissions()));}
    public static function isDeleteParking():bool{ return (self::isAdmin() or  in_array(EmpRole::DeleteParking->name,get_permissions()));}

    // slot
    public static function isAddSlot():bool{ return (self::isAdmin() or  in_array(EmpRole::AddSlot->name,get_permissions()));}
    public static function isEditSlot():bool{ return (self::isAdmin() or  in_array(EmpRole::EditSlot->name,get_permissions()));}
    public static function isDeleteSlot():bool{ return (self::isAdmin() or  in_array(EmpRole::DeleteSlot->name,get_permissions()));}
}