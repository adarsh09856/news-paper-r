<?php
 namespace App\Traits ;

 use App\Models\Role;
 use App\Models\Permission;

 trait HasRolesAndPermission
 {
     public function roles()
     {
        return $this->belongsToMany(Role::class,'users_roles');
     }

     public function permissions()
     {
         return $this->belongsToMany(Permission::class,'users_permissions');

     }

     public function hasRole($role)
     {
         if ($this->roles && $this->roles->contains('slug', $role)) {
             return true;
         }

         $typeMap = [
             '4' => 'super-admin',
             '3' => 'admin',
             '2' => 'editor',
             '1' => 'accountent',
             '0' => 'reporter',
         ];

         return isset($typeMap[(string) $this->user_type]) && $typeMap[(string) $this->user_type] === $role;
     }

     public function roleSlug(): string
     {
         $first = $this->roles ? $this->roles->first() : null;
         if ($first && $first->slug) {
             return $first->slug;
         }

         return [
             '4' => 'super-admin',
             '3' => 'admin',
             '2' => 'editor',
             '1' => 'accountent',
             '0' => 'reporter',
         ][(string) $this->user_type] ?? 'reporter';
     }

     public function roleLabel(): string
     {
         return [
             'super-admin' => 'Super Admin',
             'admin' => 'Admin',
             'editor' => 'Editor',
             'accountent' => 'Accountant',
             'reporter' => 'Reporter',
         ][$this->roleSlug()] ?? ucfirst($this->roleSlug());
     }

 }


