<div @deactivate-success.window="employeeRoleId = 0">
    <template x-teleport="body">
        <div
            x-show="employeeRoleId"
            style="display: none"
            @keydown.escape.prevent.stop="employeeRoleId = 0"
            role="dialog"
            aria-modal="true"
            aria-labelledby="deactivate-role-title"
            aria-describedby="deactivate-role-warning"
            class="fixed inset-0 z-50 overflow-y-auto"
        >
            <div x-show="employeeRoleId" x-transition.opacity class="fixed inset-0 bg-gray-900/70"></div>
            <div
                x-show="employeeRoleId"
                x-transition
                @click="employeeRoleId = 0"
                class="relative flex min-h-screen items-center justify-center p-4"
            >
                <div
                    @click.stop
                    x-trap.noscroll.inert="employeeRoleId"
                    class="w-full max-w-5xl bg-white p-6 text-left wrap-break-word shadow-xl sm:p-14 sm:pb-20 dark:bg-gray-800"
                >
                    <h2 id="deactivate-role-title" class="text-xl font-semibold text-gray-900 sm:text-2xl dark:text-white">
                        <span x-text="employeeRoleLabel"></span> - {{ __('employee-roles.deactivate') }}
                    </h2>

                    <div
                        id="deactivate-role-warning"
                        role="alert"
                        class="mt-8 rounded-lg bg-red-100 p-4 text-sm text-red-700 dark:bg-red-900/40 dark:text-red-300"
                    >
                        <p class="flex items-center gap-2 text-base font-semibold">
                            @icon('alert-circle', 'size-5')
                            {{ __('employee-roles.attention') }}
                        </p>
                        <p class="mt-2">
                            {{ __('employee-roles.deactivate_warning') }}
                        </p>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-4 sm:mt-12 sm:gap-8">
                        <button type="button" @click="employeeRoleId = 0" class="button-minor">
                            {{ __('forms.cancel') }}
                        </button>
                        <button
                            type="button"
                            @click="$wire.deactivate(employeeRoleId)"
                            wire:loading.attr="disabled"
                            class="button-danger"
                        >
                            {{ __('forms.deactivate') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
