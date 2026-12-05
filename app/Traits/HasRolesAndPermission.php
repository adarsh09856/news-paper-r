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

     public function hasRole(...$roles)
     {
         $flatRoles = collect($roles)->flatten()->filter()->all();
         $typeMap = [
             '4' => 'super-admin',
             '3' => 'admin',
             '2' => 'editor',
             '1' => 'accountent',
             '0' => 'reporter',
         ];

         foreach ($flatRoles as $role) {
             if ($this->roles && $this->roles->contains('slug', $role)) {
                 return true;
             }

             if (isset($typeMap[(string) $this->user_type]) && $typeMap[(string) $this->user_type] === $role) {
                 return true;
             }
         }

         return false;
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

     public function hasPermission(string $slug): bool
     {
         if ($this->hasRole('super-admin', 'admin', 'editor')) {
             return true;
         }

         if ($this->permissions && $this->permissions->contains('slug', $slug)) {
             return true;
         }

         if ($this->roles) {
             foreach ($this->roles as $role) {
                 if ($role->permissions && $role->permissions->contains('slug', $slug)) {
                     return true;
                 }
             }
         }

         if ((string) $this->user_type === '0' && in_array($slug, ['view', 'create', 'edit'], true)) {
             return true;
         }

         return false;
     }

 }


