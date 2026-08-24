#!/bin/bash
sed -i 's|<div class="flex items-center md:hidden">|<div class="flex items-center md:hidden"> \
                <button type="button" @click="mobileMenuOpen = true" class="-ml-2 mr-2 inline-flex h-12 w-12 items-center justify-center rounded-md text-slate-500 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500"> \
                    <span class="sr-only">Open sidebar</span> \
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"> \
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /> \
                    </svg> \
                </button> |g' resources/views/components/layout/admin.blade.php
