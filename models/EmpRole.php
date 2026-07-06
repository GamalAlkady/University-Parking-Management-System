<?php

enum EmpRole:string
{
    case Admin="Admin";
    case DeleteEmployee="Delete Employee";
    case ChangeRoleEmployee="Change Role Employee";
    case BlockStudent='Block Student';
    case AcceptRequests='Accept Requests';

    case AddParking='Add Parking';
    case DeleteParking='Delete Parking';
    case EditParking='Edit Parking';

    case AddSlot='Add Slot';
    case EditSlot='Edit Slot';
    case DeleteSlot='Delete Slot';

    case ManageRoles='Manage Roles';
}