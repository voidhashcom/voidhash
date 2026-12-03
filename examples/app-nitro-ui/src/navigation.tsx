import { useScreenTracking } from "@voidhash/nitro-ui/navigation";
import { Platform } from "nitro-ui-core";
import {
  createBottomTabNavigator,
  createStackNavigator,
  NavigationContainer,
  type StackNavigationProp,
  type TabNavigationProp,
} from "nitro-ui-navigation";

import accountIcon from "./assets/icons/account.svg";
import notesIcon from "./assets/icons/notes.svg";
import upgradeIcon from "./assets/icons/upgrade.svg";
import { AccountScreen } from "./screens/account";
import { NoteScreen } from "./screens/note";
import { NotesScreen } from "./screens/notes";
import { UpgradeScreen } from "./screens/upgrade";

/**
 * The three tabs, each a stack so its screen has a native navigation bar. Opening the Upgrade
 * tab can carry why the hosted paywall did not open.
 */
export type TabRoutes = {
  NotesTab: undefined;
  UpgradeTab: { screen: "Upgrade"; params?: UpgradeRoutes["Upgrade"] } | undefined;
  AccountTab: undefined;
};

/** The Notes tab's stack: the list, and one note pushed over it. */
export type NotesRoutes = {
  Notes: undefined;
  Note: { id: string };
};

export type UpgradeRoutes = { Upgrade: { reason?: string } | undefined };
export type AccountRoutes = { Account: undefined };

export type TabsNavigation = TabNavigationProp<TabRoutes>;
export type NotesNavigation = StackNavigationProp<NotesRoutes>;
export type NoteRoute = { key: string; name: "Note"; params: NotesRoutes["Note"] };
export type UpgradeRoute = { key: string; name: "Upgrade"; params: UpgradeRoutes["Upgrade"] };

const Tab = createBottomTabNavigator<TabRoutes>();
const NotesStack = createStackNavigator<NotesRoutes>();
const UpgradeStack = createStackNavigator<UpgradeRoutes>();
const AccountStack = createStackNavigator<AccountRoutes>();

function NotesTab() {
  return (
    <NotesStack.Navigator>
      <NotesStack.Screen component={NotesScreen} name="Notes" />
      <NotesStack.Screen component={NoteScreen} name="Note" options={{ title: "Note" }} />
    </NotesStack.Navigator>
  );
}

function UpgradeTab() {
  return (
    <UpgradeStack.Navigator>
      <UpgradeStack.Screen component={UpgradeScreen} name="Upgrade" />
    </UpgradeStack.Navigator>
  );
}

function AccountTab() {
  return (
    <AccountStack.Navigator>
      <AccountStack.Screen component={AccountScreen} name="Account" />
    </AccountStack.Navigator>
  );
}

/**
 * The tabs, with every screen the user lands on recorded as a `$screen` event: the native back
 * button and gesture, and the tab bar, change the navigation state like any navigation the app
 * starts. Rendered inside `voidhash.Provider`, which `useScreenTracking` reads.
 */
export function AppNavigation() {
  const screenTracking = useScreenTracking();

  return (
    <NavigationContainer
      onReady={screenTracking.onReady}
      onStateChange={screenTracking.onStateChange}
      ref={screenTracking.ref}
    >
      <Tab.Navigator>
        <Tab.Screen
          component={NotesTab}
          name="NotesTab"
          options={{
            tabBarIcon: Platform.select({ android: notesIcon, ios: { sfSymbol: "note.text" } }),
            title: "Notes",
          }}
        />
        <Tab.Screen
          component={UpgradeTab}
          name="UpgradeTab"
          options={{
            tabBarIcon: Platform.select({ android: upgradeIcon, ios: { sfSymbol: "sparkles" } }),
            title: "Upgrade",
          }}
        />
        <Tab.Screen
          component={AccountTab}
          name="AccountTab"
          options={{
            tabBarIcon: Platform.select({
              android: accountIcon,
              ios: { sfSymbol: "person.crop.circle" },
            }),
            title: "Account",
          }}
        />
      </Tab.Navigator>
    </NavigationContainer>
  );
}
