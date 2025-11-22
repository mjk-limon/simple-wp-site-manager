import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useForm, usePage } from '@inertiajs/react';

export default function SiteCreate() {
    const { errors } = usePage().props;

    const { data, setData, post } = useForm({
        domain: '',
        server_ip: '',
        server_port: 22,
        server_user: '',
        server_password: '',
        db_name: '',
        db_user: '',
        db_password: '',
    });

    const submit = (e) => {
        e.preventDefault();

        post('/sites');
        // router.post(route('sites.store'), values);
    };

    return (
        <div className="mx-auto max-w-xl p-6">
            <h1 className="mb-4 text-xl font-semibold">
                Create WordPress Site
            </h1>

            <Card className="rounded-2xl border shadow-sm">
                <CardContent className="space-y-4 p-6">
                    <form onSubmit={submit} className="space-y-4">
                        <div className="space-y-1">
                            <Label>Project</Label>
                            <Input
                                value={data.domain}
                                onChange={(e) =>
                                    setData('domain', e.target.value)
                                }
                            />
                            {errors.domain && (
                                <p className="text-sm text-red-500">
                                    {errors.domain}
                                </p>
                            )}
                        </div>

                        <div className="grid grid-cols-1 gap-6 pb-6 md:grid-cols-2">
                            <h3 className="text-xl font-semibold col-span-full text-indigo-600">Server SSH Details</h3>
                            <div className="space-y-1">
                                <Label>Server IP</Label>
                                <Input
                                    value={data.server_ip}
                                    onChange={(e) =>
                                        setData('server_ip', e.target.value)
                                    }
                                />
                                {errors.server_ip && (
                                    <p className="text-sm text-red-500">
                                        {errors.server_ip}
                                    </p>
                                )}
                            </div>

                            <div className="space-y-1">
                                <Label>Server Port</Label>
                                <Input
                                    type="number"
                                    value={data.server_port}
                                    onChange={(e) =>
                                        setData(
                                            'server_port',
                                            parseInt(e.target.value),
                                        )
                                    }
                                />
                                {errors.server_port && (
                                    <p className="text-sm text-red-500">
                                        {errors.server_port}
                                    </p>
                                )}
                            </div>
                        </div>

                        <div className="grid grid-cols-1 gap-6 border-b pb-6 md:grid-cols-2">
                            <div className="space-y-1">
                                <Label>Server Username</Label>
                                <Input
                                    value={data.server_user}
                                    onChange={(e) =>
                                        setData('server_user', e.target.value)
                                    }
                                />
                                {errors.server_user && (
                                    <p className="text-sm text-red-500">
                                        {errors.server_user}
                                    </p>
                                )}
                            </div>

                            <div className="space-y-1">
                                <Label>SSH Password / Key</Label>
                                <Input
                                    type="password"
                                    value={data.server_password}
                                    onChange={(e) =>
                                        setData(
                                            'server_password',
                                            e.target.value,
                                        )
                                    }
                                />
                                {errors.server_password && (
                                    <p className="text-sm text-red-500">
                                        {errors.server_password}
                                    </p>
                                )}
                            </div>
                        </div>

                        <div className="grid grid-cols-1 gap-6 pb-6 md:grid-cols-3">
                            <h3 className="col-span-full text-xl font-semibold text-indigo-600">
                                Database Connection Details
                            </h3>

                            <div className="space-y-1">
                                <Label>Database Name</Label>
                                <Input
                                    value={data.db_name}
                                    onChange={(e) =>
                                        setData('db_name', e.target.value)
                                    }
                                />
                                {errors.db_name && (
                                    <p className="text-sm text-red-500">
                                        {errors.db_name}
                                    </p>
                                )}
                            </div>

                            <div className="space-y-1">
                                <Label>Database User</Label>
                                <Input
                                    value={data.db_user}
                                    onChange={(e) =>
                                        setData('db_user', e.target.value)
                                    }
                                />
                                {errors.db_user && (
                                    <p className="text-sm text-red-500">
                                        {errors.db_user}
                                    </p>
                                )}
                            </div>

                            <div className="space-y-1">
                                <Label>Database Password</Label>
                                <Input
                                    type="password"
                                    value={data.db_password}
                                    onChange={(e) =>
                                        setData('db_password', e.target.value)
                                    }
                                />
                                {errors.db_password && (
                                    <p className="text-sm text-red-500">
                                        {errors.db_password}
                                    </p>
                                )}
                            </div>
                        </div>

                        <Button type="submit" className="w-full">
                            Create
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>
    );
}
