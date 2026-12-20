import React, { useEffect, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { Formik, FormikHelpers } from 'formik';
import { object, ref as yupRef, string } from 'yup';
import Reaptcha from 'reaptcha';
import tw from 'twin.macro';
import { useStoreState } from 'easy-peasy';
import register from '@/api/auth/register';
import LoginFormContainer from '@/components/auth/LoginFormContainer';
import Field from '@/components/elements/Field';
import Button from '@/components/elements/Button';
import useFlash from '@/plugins/useFlash';

interface Values {
    name_first: string;
    name_last: string;
    username: string;
    email: string;
    password: string;
    password_confirmation: string;
}

const RegisterContainer = () => {
    const recaptchaRef = useRef<Reaptcha>(null);
    const [token, setToken] = useState('');

    const { clearFlashes, clearAndAddHttpError } = useFlash();
    const { enabled: recaptchaEnabled, siteKey } = useStoreState((state) => state.settings.data!.recaptcha);

    useEffect(() => {
        clearFlashes();
    }, []);

    const onSubmit = (values: Values, { setSubmitting }: FormikHelpers<Values>) => {
        clearFlashes();

        if (recaptchaEnabled && !token) {
            recaptchaRef.current!.execute().catch((error) => {
                console.error(error);
                setSubmitting(false);
                clearAndAddHttpError({ error });
            });
            return;
        }

        register({ ...values, recaptchaData: token })
            .then((response) => {
                // @ts-expect-error redirect on register
                window.location = response.intended || '/';
            })
            .catch((error) => {
                console.error(error);
                setToken('');
                if (recaptchaRef.current) recaptchaRef.current.reset();
                setSubmitting(false);
                clearAndAddHttpError({ error });
            });
    };

    return (
        <Formik
            onSubmit={onSubmit}
            initialValues={{
                name_first: '',
                name_last: '',
                username: '',
                email: '',
                password: '',
                password_confirmation: '',
            }}
            validationSchema={object().shape({
                name_first: string().required('First name is required.'),
                name_last: string().required('Last name is required.'),
                username: string().min(3, 'Username must be at least 3 characters.').required('Username is required.'),
                email: string().email('Enter a valid email address.').required('Email is required.'),
                password: string().min(8, 'Password must be at least 8 characters.').required('Password is required.'),
                password_confirmation: string()
                    .oneOf([yupRef('password')], 'Passwords must match.')
                    .required('Please confirm your password.'),
            })}
        >
            {({ isSubmitting, setSubmitting, submitForm }) => (
                <LoginFormContainer title={'Create Account'} css={tw`w-full block`}>
                    <div css={tw`grid grid-cols-1 md:grid-cols-2 gap-4`}>
                        <Field type={'text'} label={'First Name'} name={'name_first'} disabled={isSubmitting} />
                        <Field type={'text'} label={'Last Name'} name={'name_last'} disabled={isSubmitting} />
                    </div>
                    <div css={tw`mt-4`}>
                        <Field type={'text'} label={'Username'} name={'username'} disabled={isSubmitting} />
                    </div>
                    <div css={tw`mt-4`}>
                        <Field type={'email'} label={'Email Address'} name={'email'} disabled={isSubmitting} />
                    </div>
                    <div css={tw`mt-4`}>
                        <Field type={'password'} label={'Password'} name={'password'} disabled={isSubmitting} />
                    </div>
                    <div css={tw`mt-4`}>
                        <Field
                            type={'password'}
                            label={'Confirm Password'}
                            name={'password_confirmation'}
                            disabled={isSubmitting}
                        />
                    </div>
                    <div css={tw`mt-6`}>
                        <Button
                            type={'submit'}
                            size={'xlarge'}
                            isLoading={isSubmitting}
                            disabled={isSubmitting}
                            className={
                                'w-full rounded-lg bg-violet-500 hover:bg-violet-400 text-black font-semibold border-0 shadow-[0_0_24px_rgba(168,121,255,0.32)]'
                            }
                        >
                            Create Account
                        </Button>
                    </div>
                    {recaptchaEnabled && (
                        <Reaptcha
                            ref={recaptchaRef}
                            size={'invisible'}
                            sitekey={siteKey || '_invalid_key'}
                            onVerify={(response) => {
                                setToken(response);
                                submitForm();
                            }}
                            onExpire={() => {
                                setSubmitting(false);
                                setToken('');
                            }}
                        />
                    )}
                    <div css={tw`mt-6 text-center text-xs text-neutral-300`}>
                        Already have an account?{' '}
                        <Link
                            to={'/auth/login'}
                            css={tw`text-violet-400 font-medium no-underline hover:text-violet-300 transition-colors`}
                        >
                            Sign in
                        </Link>
                    </div>
                </LoginFormContainer>
            )}
        </Formik>
    );
};

export default RegisterContainer;
